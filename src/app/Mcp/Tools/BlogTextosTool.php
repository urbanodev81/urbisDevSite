<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\Texto;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/** A tela Blog › Textos (só os do banco; os .md ainda não importados ficam fora). */
#[Name('blog-textos')]
#[Title('Blog — textos')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('Textos do blog guardados no painel: quantos em cada situação (rascunho, agendado, publicado, arquivado) e a lista com título, data, seção e endereço público.')]
class BlogTextosTool extends FerramentaDoPainel
{
    private const SITUACOES = ['rascunho', 'agendado', 'publicado', 'arquivado'];

    protected function permissao(): string
    {
        return 'blog.gerenciar';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'situacao' => $schema->string()->enum(self::SITUACOES)->description('Filtra a lista. Sem ela, vêm todos os que não estão arquivados.'),
        ];
    }

    protected function consultar(Request $request): Response
    {
        $f = $request->validate(['situacao' => ['nullable', 'in:'.implode(',', self::SITUACOES)]]);
        $filtro = $f['situacao'] ?? null;

        $textos = Texto::query()->withTrashed()->orderByDesc('data')->orderByDesc('id')->get();
        $situacaoDe = fn (Texto $t) => $t->trashed() ? 'arquivado' : $t->situacao();

        $contagem = array_fill_keys(self::SITUACOES, 0);
        foreach ($textos as $t) {
            $contagem[$situacaoDe($t)]++;
        }

        $lista = $textos
            ->filter(fn (Texto $t) => $filtro === null ? ! $t->trashed() : $situacaoDe($t) === $filtro)
            ->map(fn (Texto $t) => array_filter([
                'titulo' => $t->titulo,
                'slug' => $t->slug,
                'data' => $t->data->toDateString(),
                'situacao' => $situacaoDe($t),
                'secao' => $t->secao,
                'url' => $situacaoDe($t) === 'publicado' ? url('/blog/'.$t->slug) : null,
            ], fn ($v) => $v !== null && $v !== ''))->values()->all();

        return Response::json([
            'contagem' => $contagem,
            'textos' => $lista,
            'painel' => route('painel.blog.textos.index'),
        ]);
    }
}
