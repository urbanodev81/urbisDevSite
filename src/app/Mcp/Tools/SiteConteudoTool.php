<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\Lancamento;
use App\Models\Pergunta;
use App\Models\Servico;
use App\Support\LancamentosDoSite;
use App\Support\Portfolio;
use App\Support\ServicosDoSite;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/**
 * O que está no site: as telas Site › Serviços, Site › Lançamentos (banner) e
 * Site › Perguntas, com as linhas ocultas marcadas, mais os Trabalhos que vêm
 * do Sócrates (o mesmo cache que a home usa).
 */
#[Name('site-conteudo')]
#[Title('O que está no site')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('O conteúdo editável da home: serviços ("O que fazemos"), slides do banner, perguntas frequentes — na ordem do site, com as linhas ocultas marcadas (no_site: false) — e os trabalhos e vídeos do portfólio que vêm do Sócrates (destaque = aparece na home).')]
class SiteConteudoTool extends FerramentaDoPainel
{
    protected function permissao(): string
    {
        return 'configuracoes.gerenciar';
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }

    protected function consultar(Request $request): Response
    {
        $servicos = Servico::query()->orderBy('ordem')->orderBy('id')->get()
            ->map(fn (Servico $s) => [
                'no_site' => (bool) $s->ativo,
                'titulo' => $s->titulo,
                'frente' => $s->frente,
                'texto' => $s->texto,
                'situacao' => ServicosDoSite::SITUACOES[$s->situacao] ?? $s->situacao,
                'link' => $s->link_url ? ['url' => $s->link_url, 'rotulo' => $s->link_rotulo] : null,
            ])->all();

        $banner = Lancamento::query()->orderBy('ordem')->orderBy('id')->get()
            ->map(fn (Lancamento $l) => array_filter([
                'no_site' => (bool) $l->ativo,
                'etiqueta' => $l->etiqueta,
                'titulo' => $l->titulo,
                'texto' => $l->texto,
                'botao' => ['rotulo' => $l->chamada, 'url' => $l->url],
                'botao_secundario' => $l->secundario_url ? ['rotulo' => $l->secundario, 'url' => $l->secundario_url] : null,
                'nota' => $l->nota,
                'imagem' => url(LancamentosDoSite::url($l->imagem) ?? ''),
            ], fn ($v) => $v !== null && $v !== ''))->all();

        $perguntas = Pergunta::query()->orderBy('ordem')->orderBy('id')->get()
            ->map(fn (Pergunta $p) => ['no_site' => (bool) $p->ativo, 'pergunta' => $p->pergunta, 'explicacao' => $p->explicacao])
            ->all();

        // `Portfolio` é singleton e guarda a 1ª leitura; o stdio vive a sessão
        // inteira, então cada pergunta pede uma instância nova (o cache de 30 min vale).
        app()->forgetInstance(Portfolio::class);
        $portfolio = app(Portfolio::class)->dados();
        $categorias = array_column($portfolio['categorias'], 'nome', 'chave');

        return Response::json([
            'servicos' => $servicos,
            'banner' => $banner,
            'perguntas' => $perguntas,
            'trabalhos' => array_map(fn (array $i) => array_filter([
                'categoria' => $categorias[$i['categoria'] ?? ''] ?? ($i['categoria'] ?? null),
                'titulo' => $i['titulo'] ?? null,
                'resumo' => $i['resumo'] ?? null,
                'estado' => $i['estado'] ?? null,
                // A cópia guardada antes de 18/12 não tem `destaque` (ver `Portfolio::paraHome`).
                'destaque_na_home' => $i['destaque'] ?? false,
                'cliente' => $i['nome'] ?? null,
                'url' => $i['url'] ?? null,
            ], fn ($v) => $v !== null && $v !== ''), $portfolio['itens']),
            // Vídeos (19/12/2026): só de cliente que autorizou; a cópia de antes não tem a chave.
            'videos' => array_map(fn (array $v) => array_filter([
                'titulo' => $v['titulo'],
                'resumo' => $v['resumo'],
                'formato' => $v['formato'],
                'destaque_na_home' => $v['destaque'],
                'cliente' => $v['nome'],
                'link' => Portfolio::linkDoVideo($v),
            ], fn ($x) => $x !== null && $x !== ''), $portfolio['videos'] ?? []),
            'onde_mudar' => [
                'servicos' => route('painel.servicos.index'),
                'trabalhos' => 'No Sócrates, guia Portfólio de cada projeto.',
            ],
        ]);
    }
}
