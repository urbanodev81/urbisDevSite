<?php

declare(strict_types=1);

use App\Support\Portfolio;
use Illuminate\Support\Facades\Http;

/**
 * Destaque na home (18/12/2026, em-voo `urbisdev-vitrine-e-portfolio.md`, F3).
 * O que se prova: com algum trabalho marcado "destaque" no Sócrates, a home
 * mostra só os destacados, na ordem de lá; sem nenhum, segue um de cada
 * categoria; /trabalhos sempre mostra todos; e só `true` de verdade conta.
 */
function portfolioDoSocrates(array $destaques): array
{
    $item = fn (string $titulo, string $categoria, mixed $destaque) => [
        'categoria' => $categoria, 'titulo' => $titulo, 'resumo' => null, 'estado' => 'no-ar',
        'nome' => $titulo, 'url' => null, 'captura' => null, 'destaque' => $destaque,
    ];

    return [
        'categorias' => [
            ['chave' => 'sistema-sob-medida', 'nome' => 'Sistema sob medida', 'descricao' => ''],
            ['chave' => 'site-imobiliario', 'nome' => 'Site de imobiliária', 'descricao' => ''],
            ['chave' => 'site-de-servico', 'nome' => 'Site de serviço', 'descricao' => ''],
        ],
        'itens' => [
            $item('Sistema Um', 'sistema-sob-medida', $destaques['Sistema Um'] ?? false),
            $item('Imobiliária A', 'site-imobiliario', $destaques['Imobiliária A'] ?? false),
            $item('Imobiliária B', 'site-imobiliario', $destaques['Imobiliária B'] ?? false),
            $item('Oficina', 'site-de-servico', $destaques['Oficina'] ?? false),
        ],
    ];
}

beforeEach(function () {
    config(['portfolio.url' => 'https://socrates.test/api/portfolio']);
});

test('sem destaque a home mostra um de cada categoria', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioDoSocrates([]))]);

    $home = app(Portfolio::class)->paraHome();

    expect(array_map(fn ($c) => $c['itens'][0]['titulo'], $home))->toBe(['Sistema Um', 'Imobiliária A', 'Oficina'])
        ->and(count($home[1]['itens']))->toBe(2);
});

test('com destaque a home mostra so os destacados, com a categoria de cada um', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioDoSocrates(['Imobiliária B' => true, 'Oficina' => true]))]);

    $home = app(Portfolio::class)->paraHome();

    expect(array_map(fn ($c) => $c['itens'][0]['titulo'], $home))->toBe(['Imobiliária B', 'Oficina'])
        ->and(array_column($home, 'nome'))->toBe(['Site de imobiliária', 'Site de serviço'])
        ->and(array_map(fn ($c) => count($c['itens']), $home))->toBe([1, 1]);

    $this->get('/')->assertOk()->assertSee('Imobiliária B')->assertDontSee('Imobiliária A')->assertDontSee('Sistema Um');
});

test('trabalhos segue mostrando todos mesmo com destaque', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioDoSocrates(['Oficina' => true]))]);

    $this->get('/trabalhos')->assertOk()->assertSee('Sistema Um')->assertSee('Imobiliária A')->assertSee('Imobiliária B')->assertSee('Oficina');
});

test('so true conta como destaque', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioDoSocrates(['Oficina' => 'sim', 'Sistema Um' => 1]))]);

    expect(array_column(app(Portfolio::class)->dados()['itens'], 'destaque'))->toBe([false, false, false, false])
        ->and(count(app(Portfolio::class)->paraHome()))->toBe(3);
});
