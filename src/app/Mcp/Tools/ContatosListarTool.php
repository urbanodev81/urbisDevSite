<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Enums\StatusContato;
use App\Models\Contato;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/** A caixa de contatos do painel (Contatos), com o mesmo filtro e a mesma ordem da tela. */
#[Name('contatos-listar')]
#[Title('Contatos — caixa')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('Caixa de contatos (leads) do site. Sem filtro, igual à tela: só os novos, o que espera há mais tempo primeiro. Traz o resumo (novos, aviso por e-mail que não saiu) e um trecho de cada mensagem. E-mail e telefone só com com_contatos.')]
class ContatosListarTool extends FerramentaDoPainel
{
    private const LIMITE_MAXIMO = 100;

    protected function permissao(): string
    {
        return 'leads.ver';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'status' => $schema->string()->enum([...array_column(StatusContato::cases(), 'value'), 'todos'])
                ->description('novo (padrão), respondido, proposta, descartado ou todos.'),
            'arquivados' => $schema->boolean()->description('Só os arquivados. Padrão: não.'),
            'com_contatos' => $schema->boolean()->description('Inclui e-mail e telefone (dado pessoal). Padrão: não.'),
            'limite' => $schema->integer()->min(1)->max(self::LIMITE_MAXIMO)->description('Máximo de contatos (padrão 30, teto 100).'),
        ];
    }

    protected function consultar(Request $request): Response
    {
        $f = $request->validate([
            'status' => ['nullable', Rule::in([...array_column(StatusContato::cases(), 'value'), 'todos'])],
            'arquivados' => ['nullable', 'boolean'],
            'com_contatos' => ['nullable', 'boolean'],
            'limite' => ['nullable', 'integer', 'min:1', 'max:'.self::LIMITE_MAXIMO],
        ]);
        $arquivados = (bool) ($f['arquivados'] ?? false);
        $status = $f['status'] ?? 'novo';
        $comContatos = (bool) ($f['com_contatos'] ?? false);

        $base = Contato::query()
            ->when($arquivados, fn ($q) => $q->onlyTrashed())
            ->when(! $arquivados && $status !== 'todos', fn ($q) => $q->where('status', $status));

        // A ordem da tela: na fila de um status, quem espera há mais tempo primeiro.
        $maisAntigoPrimeiro = ! $arquivados && $status !== 'todos';
        $total = (clone $base)->count();

        $contatos = $base->orderBy('created_at', $maisAntigoPrimeiro ? 'asc' : 'desc')
            ->limit((int) ($f['limite'] ?? 30))->get()
            ->map(fn (Contato $c) => array_filter([
                'uuid' => $c->uuid,
                'nome' => $c->nome,
                'email' => $comContatos ? $c->email : null,
                'telefone' => $comContatos ? $c->telefone : null,
                'ramo' => $c->ramo,
                'origem' => $c->origemLegivel(),
                'trecho' => $c->mensagem ? mb_strimwidth($c->mensagem, 0, 140, '…') : null,
                'status' => $c->status->rotulo(),
                'recebido_em' => $c->created_at->toIso8601String(),
                'dias_esperando' => $c->diasEsperando(),
                'aviso_por_email_falhou' => $c->emailFalhou() ?: null,
            ], fn ($v) => $v !== null && $v !== ''));

        return Response::json([
            'resumo' => [
                'novos' => Contato::query()->novos()->count(),
                'aviso_por_email_falhou' => Contato::query()->whereNull('email_enviado_em')->whereNotNull('email_erro')->count(),
                'total' => Contato::query()->count(),
                'arquivados' => Contato::onlyTrashed()->count(),
            ],
            'filtro' => $arquivados ? 'arquivados' : $status,
            'total_no_filtro' => $total,
            'devolvidos' => $contatos->count(),
            'contatos' => $contatos->values()->all(),
            'painel' => route('painel.contatos.index'),
        ]);
    }
}
