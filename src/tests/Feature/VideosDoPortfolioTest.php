<?php

declare(strict_types=1);

use App\Support\Portfolio;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Vídeos do portfólio (19/12/2026, em-voo `urbisdev-videos-no-portfolio.md`).
 * O que se prova: o site só aceita o id do YouTube (nada de URL livre), monta
 * o player sem cookie só no clique, a capa vem do mesmo servidor do
 * portfólio, a home mostra só os vídeos com destaque, e cópia antiga do cache
 * sem a chave `videos` não quebra nada.
 */
function videoDoSocrates(array $extra = []): array
{
    return $extra + [
        'id' => 'abc123abc123',
        'youtube' => 'p8vy_FZvm0Y',
        'formato' => 'vertical',
        'titulo' => 'Reparo de motor',
        'resumo' => 'Vídeo curto para as redes.',
        'destaque' => false,
        'nome' => 'WJ Mecânica',
        'url' => 'https://wjmecanico.com.br',
        'capa' => null,
    ];
}

function portfolioSoDeVideos(array $videos): array
{
    return ['categorias' => [['chave' => 'sistema', 'nome' => 'Sistema sob medida', 'descricao' => '']], 'itens' => [], 'videos' => $videos];
}

beforeEach(function () {
    config(['portfolio.url' => 'https://socrates.test/api/portfolio']);
});

test('so com videos a pagina de trabalhos existe e mostra o link do youtube, sem iframe', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([videoDoSocrates()]))]);

    $html = $this->get('/trabalhos')->assertOk()
        ->assertSee('id="videos"', false)
        ->assertSee('Reparo de motor')
        ->assertSee('Para <a href="https://wjmecanico.com.br"', false)
        ->assertSee('href="https://www.youtube.com/shorts/p8vy_FZvm0Y"', false)
        ->assertSee('data-youtube="p8vy_FZvm0Y"', false)
        ->getContent();

    // Nada do YouTube carrega antes do clique: o endereço do player só existe no script.
    expect($html)->not->toContain('<iframe')
        ->and(substr_count($html, 'youtube-nocookie.com/embed/'))->toBe(1);
});

test('id que nao e do youtube, titulo vazio e formato estranho sao recusados ou corrigidos', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([
        videoDoSocrates(['youtube' => '"><script>x']),
        videoDoSocrates(['youtube' => 'https://evil.example.com/x']),
        videoDoSocrates(['titulo' => '  ']),
        videoDoSocrates(['formato' => 'diagonal', 'url' => 'http://sem-https.example.com', 'destaque' => 'sim']),
    ]))]);

    $videos = app(Portfolio::class)->videos();

    expect($videos)->toHaveCount(1)
        ->and($videos[0]['formato'])->toBe('horizontal')
        ->and($videos[0]['url'])->toBeNull()
        ->and($videos[0]['destaque'])->toBeFalse();
});

test('a home mostra so os videos com destaque, e sem nenhum a secao nao existe', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([
        videoDoSocrates(['titulo' => 'Reparo de motor', 'destaque' => true]),
        videoDoSocrates(['titulo' => 'Troca de correia', 'youtube' => 'dQw4w9WgXcQ']),
    ]))]);

    $this->get('/')->assertOk()->assertSee('id="videos"', false)->assertSee('Reparo de motor')->assertDontSee('Troca de correia');
    $this->get('/trabalhos')->assertOk()->assertSee('Reparo de motor')->assertSee('Troca de correia');
});

test('sem video com destaque a home nao tem a secao', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([videoDoSocrates()]))]);

    $this->get('/')->assertOk()->assertDontSee('id="videos"', false);
});

test('a capa vem do servidor do portfolio e fica no disco daqui; de outro lugar, nao', function () {
    Storage::fake('local');
    $jpg = UploadedFile::fake()->image('capa.jpg', 480, 360)->get();
    Http::fake([
        'socrates.test/api/portfolio' => Http::response(portfolioSoDeVideos([
            videoDoSocrates(['capa' => 'https://socrates.test/api/portfolio/capas/abcdefghij0123456789.jpg']),
            videoDoSocrates(['titulo' => 'De fora', 'capa' => 'https://evil.example.com/api/portfolio/capas/zzzzzzzzzz0123456789.jpg']),
        ])),
        'socrates.test/*' => Http::response($jpg, 200, ['Content-Type' => 'image/jpeg']),
        '*' => Http::response($jpg),
    ]);

    $videos = app(Portfolio::class)->videos();

    expect($videos[0]['capa'])->toBe('abcdefghij0123456789.jpg')
        ->and($videos[1]['capa'])->toBeNull();
    Storage::disk('local')->assertExists('portfolio/abcdefghij0123456789.jpg');
    $this->get('/trabalhos/capturas/abcdefghij0123456789.jpg')->assertOk();
    Http::assertNotSent(fn ($r) => str_contains($r->url(), 'evil.example.com'));
});

test('a capa de video em uso nao e apagada na limpeza das capturas', function () {
    Storage::fake('local');
    Storage::disk('local')->put('portfolio/abcdefghij0123456789.jpg', 'x');
    Storage::disk('local')->put('portfolio/sobradesobra01234567.jpg', 'x');
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([
        videoDoSocrates(['capa' => 'https://socrates.test/api/portfolio/capas/abcdefghij0123456789.jpg']),
    ]))]);

    app(Portfolio::class)->dados();

    Storage::disk('local')->assertExists('portfolio/abcdefghij0123456789.jpg');
    Storage::disk('local')->assertMissing('portfolio/sobradesobra01234567.jpg');
});

test('copia antiga do cache, sem a chave videos, nao quebra nada', function () {
    Cache::forever('portfolio.ultima', ['categorias' => [], 'itens' => []]);
    Cache::put('portfolio.fresca', ['categorias' => [], 'itens' => []], now()->addMinutes(5));

    expect(app(Portfolio::class)->videos())->toBe([])
        ->and(app(Portfolio::class)->temItens())->toBeFalse();
    $this->get('/')->assertOk()->assertDontSee('id="videos"', false);
    $this->get('/trabalhos')->assertNotFound();
});

test('llms.txt lista os videos com o link do youtube', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioSoDeVideos([videoDoSocrates()]))]);

    $this->get('/llms.txt')->assertOk()
        ->assertSee('## Vídeos', false)
        ->assertSee('- Reparo de motor (para WJ Mecânica): Vídeo curto para as redes. <https://www.youtube.com/shorts/p8vy_FZvm0Y>', false);
});
