<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Support\VisitasDoSite;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/** O mesmo relatório da tela Visitas (`VisitasDoSite::paraOPainel`). */
#[Name('visitas')]
#[Title('Visitas do site')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('Visitas do site no período (padrão 30 dias), contra o período anterior de mesmo tamanho: resumo, visitas por dia e as 15 páginas mais vistas. É o relatório da tela Visitas do painel; robôs já vêm separados.')]
class VisitasTool extends FerramentaDoPainel
{
    protected function permissao(): string
    {
        return 'visitas.ver';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'dias' => $schema->integer()->min(1)->max(365)->description('Tamanho do período em dias, terminando hoje (padrão 30).'),
        ];
    }

    protected function consultar(Request $request): Response
    {
        $f = $request->validate(['dias' => ['nullable', 'integer', 'min:1', 'max:365']]);

        $relatorio = app(VisitasDoSite::class)->paraOPainel((int) ($f['dias'] ?? 30));

        if ($relatorio['erro'] ?? false) {
            return Response::error('O relatório de visitas não pôde ser lido agora (o erro foi para o log).');
        }

        return Response::json($relatorio + ['painel' => route('painel.visitas')]);
    }
}
