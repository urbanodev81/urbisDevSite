<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\BlogComentario;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

/** A tela Blog › Comentários, com o mesmo filtro e a mesma ordem. */
#[Name('blog-comentarios')]
#[Title('Blog — comentários')]
#[IsReadOnly]
#[IsIdempotent]
#[Description('Comentários do blog. Sem filtro, igual à tela: os que aguardam moderação, o mais antigo primeiro. O e-mail de quem comentou só com com_contatos.')]
class BlogComentariosTool extends FerramentaDoPainel
{
    private const LIMITE_MAXIMO = 100;

    protected function permissao(): string
    {
        return 'blog.gerenciar';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'status' => $schema->string()->enum(array_keys(BlogComentario::STATUS))
                ->description('pendente (padrão), aprovado ou recusado.'),
            'com_contatos' => $schema->boolean()->description('Inclui o e-mail de quem comentou (dado pessoal). Padrão: não.'),
            'limite' => $schema->integer()->min(1)->max(self::LIMITE_MAXIMO)->description('Máximo de comentários (padrão 30, teto 100).'),
        ];
    }

    protected function consultar(Request $request): Response
    {
        $f = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', array_keys(BlogComentario::STATUS))],
            'com_contatos' => ['nullable', 'boolean'],
            'limite' => ['nullable', 'integer', 'min:1', 'max:'.self::LIMITE_MAXIMO],
        ]);
        $status = $f['status'] ?? BlogComentario::PENDENTE;
        $comContatos = (bool) ($f['com_contatos'] ?? false);

        $comentarios = BlogComentario::query()->with('moderador:id,name')
            ->where('status', $status)
            ->orderBy('created_at', $status === BlogComentario::PENDENTE ? 'asc' : 'desc')
            ->limit((int) ($f['limite'] ?? 30))->get()
            ->map(fn (BlogComentario $c) => array_filter([
                'uuid' => $c->uuid,
                'nome' => $c->nome,
                'email' => $comContatos ? $c->email : null,
                'verificado_pelo_linkedin' => $c->verificadoPeloLinkedin() ?: null,
                'texto_do_blog' => $c->slug,
                'comentario' => $c->corpo,
                'resposta' => $c->resposta,
                'status' => BlogComentario::STATUS[$c->status]['rotulo'] ?? $c->status,
                'recebido_em' => $c->created_at->toIso8601String(),
                'moderado' => $c->moderado_em ? $c->moderado_em->toIso8601String().' por '.($c->moderador?->name ?? '—') : null,
            ], fn ($v) => $v !== null && $v !== ''));

        return Response::json([
            'pendentes' => BlogComentario::query()->pendentes()->count(),
            'filtro' => $status,
            'devolvidos' => $comentarios->count(),
            'comentarios' => $comentarios->values()->all(),
            'painel' => route('painel.blog.comentarios.index'),
        ]);
    }
}
