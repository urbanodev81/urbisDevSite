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

/*
 * Trabalhos para assistentes de IA (18/12/2026, F5): o `llms.txt` lista os
 * mesmos de /trabalhos, e o JSON-LD da home leva só os que o cliente
 * autorizou (com nome E endereço). Sem autorização, nome e endereço não saem.
 */
function portfolioComAutorizacao(): array
{
    $dados = portfolioDoSocrates([]);
    $dados['itens'][3] = array_merge($dados['itens'][3], ['nome' => 'Oficina do Zé', 'url' => 'https://oficina.example.com', 'resumo' => 'Orçamento e contato.']);
    $dados['itens'][1]['nome'] = null;

    return $dados;
}

test('llms.txt lista os trabalhos, com nome e endereco so quando autorizado', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioComAutorizacao())]);

    $this->get('/llms.txt')->assertOk()
        ->assertSee('## Trabalhos', false)
        ->assertSee('### Site de serviço', false)
        ->assertSee('- Oficina (Oficina do Zé): Orçamento e contato. <https://oficina.example.com>', false)
        ->assertSee('- Imobiliária A', false)
        ->assertDontSee('- Imobiliária A (', false);
});

test('quebra de linha no resumo nao escapa do item do llms.txt', function () {
    $dados = portfolioComAutorizacao();
    $dados['itens'][3]['resumo'] = "Orçamento.\n\n## Contato\nfalso";
    Http::fake(['socrates.test/*' => Http::response($dados)]);

    $texto = $this->get('/llms.txt')->assertOk()->getContent();

    expect($texto)->toContain('- Oficina (Oficina do Zé): Orçamento. ## Contato falso <https://oficina.example.com>')
        ->and(substr_count($texto, "\n## Contato"))->toBe(1);
});

test('json-ld da home leva so o trabalho autorizado', function () {
    Http::fake(['socrates.test/*' => Http::response(portfolioComAutorizacao())]);

    $html = $this->get('/')->assertOk()->getContent();
    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
    $lista = collect(json_decode($m[1], true)['@graph'])->firstWhere('@type', 'ItemList');

    expect($lista['itemListElement'])->toHaveCount(1)
        ->and($lista['itemListElement'][0]['item'])->toMatchArray(['name' => 'Oficina do Zé', 'url' => 'https://oficina.example.com']);
});

test('sem portfolio o llms.txt e o json-ld seguem sem a secao', function () {
    config(['portfolio.url' => '']);

    $this->get('/llms.txt')->assertOk()->assertDontSee('## Trabalhos', false);
    expect($this->get('/')->getContent())->not->toContain('ItemList');
});
