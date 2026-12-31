<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Enums\StatusContato;
use App\Models\Contato;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/** O detalhe de um contato (a tela Contatos › contato), arquivado ou não. */
#[Name('contato-detalhe')]
#[Title('Contatos — detalhe')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('Um contato pelo uuid (de contatos-listar): mensagem inteira, nota interna, status, consentimento e se o aviso por e-mail saiu. E-mail e telefone só com com_contatos.')]
class ContatoDetalheTool extends FerramentaDoPainel
{
    protected function permissao(): string
    {
        return 'leads.ver';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'uuid' => $schema->string()->required()->description('O uuid do contato.'),
            'com_contatos' => $schema->boolean()->description('Inclui e-mail e telefone (dado pessoal). Padrão: não.'),
        ];
    }

    protected function consultar(Request $request): Response
    {
        $f = $request->validate([
            'uuid' => ['required', 'uuid'],
            'com_contatos' => ['nullable', 'boolean'],
        ]);
        $comContatos = (bool) ($f['com_contatos'] ?? false);

        $c = Contato::withTrashed()->where('uuid', $f['uuid'])->first();

        if ($c === null) {
            return Response::error('Contato não encontrado.');
        }

        return Response::json(array_filter([
            'uuid' => $c->uuid,
            'nome' => $c->nome,
            'email' => $comContatos ? $c->email : null,
            'telefone' => $comContatos ? $c->telefone : null,
            'ramo' => $c->ramo,
            'origem' => $c->origemLegivel(),
            'mensagem' => $c->mensagem,
            'status' => $c->status->rotulo(),
            'nota' => $c->nota,
            'recebido_em' => $c->created_at->toIso8601String(),
            'dias_esperando' => $c->diasEsperando(),
            'consentimento_em' => $c->consentimento_em?->toIso8601String(),
            'aviso_por_email_em' => $c->email_enviado_em?->toIso8601String(),
            'aviso_por_email_falhou' => $c->emailFalhou() ?: null,
            'arquivado' => $c->trashed() ?: null,
            'painel' => route('painel.contatos.show', $c),
        ], fn ($v) => $v !== null && $v !== ''));
    }
}
