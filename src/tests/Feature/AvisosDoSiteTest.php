<?php

declare(strict_types=1);

use App\Models\User;
use App\Support\Perfis;
use Database\Seeders\PerfisESeguranca;
use UrbanoDev\AvisoNoSite\Acoes\GravarAviso;
use UrbanoDev\AvisoNoSite\Models\AvisoNoSite;
use UrbanoDev\AvisoNoSite\Origem;

/**
 * Avisos do site para o visitante (293, 01/01/2027; molde da WJ).
 * Pacote `urbanodev/aviso-no-site`: a regra e o painel moram lá; aqui, a tela,
 * a permissão e o encaixe no site Blade com a CSP e sem depender do banco
 * (esta última parte é do `SitePublicoSemBancoTest`).
 */
beforeEach(function () {
    $this->seed(PerfisESeguranca::class);
});

function contaDoAviso(string $perfil): User
{
    $usuario = User::create([
        'name' => 'Aviso '.$perfil,
        'email' => 'aviso-'.$perfil.'@teste.local',
        'password' => 'senha-de-teste-123',
        'ativo' => true,
        'email_verified_at' => now(),
    ]);
    $usuario->syncRoles([$perfil]);

    return $usuario;
}

function avisoNoAr(array $dados = []): AvisoNoSite
{
    return app(GravarAviso::class)(null, $dados + [
        'titulo' => 'Recesso de fim de ano',
        'texto' => 'Fechados de 24/12 a 02/01.',
        'ativo' => true,
        'frequencia' => 'intervalo',
    ], null, null, Origem::Cliente, null);
}

it('o administrador abre a tela e cadastra um aviso', function () {
    $this->actingAs(contaDoAviso(Perfis::ADMINISTRADOR));

    $this->get('/painel/site/avisos')->assertOk()
        ->assertInertia(fn ($p) => $p->component('Painel/AvisosDoSite/Index'));

    $this->post('/painel/site/avisos', [
        'titulo' => 'Recesso',
        'texto' => 'Recesso de 24/12 a 02/01.',
        'ativo' => 1,
        'frequencia' => 'intervalo',
        'intervalo_horas' => 24,
        'inicio' => '2026-12-20T00:00',
        'fim' => '2027-01-03T00:00',
        'kit' => 'natal',
    ])->assertSessionHasNoErrors()->assertRedirect();

    $aviso = AvisoNoSite::sole();
    expect($aviso->titulo)->toBe('Recesso')
        ->and($aviso->kit)->toBe('natal')
        ->and($aviso->inicio->utc()->format('Y-m-d H:i'))->toBe('2026-12-20 03:00');
});

it('edita, desliga, arquiva e restaura sem apagar', function () {
    $this->actingAs(contaDoAviso(Perfis::ADMINISTRADOR));
    $aviso = avisoNoAr();

    $this->post("/painel/site/avisos/{$aviso->uuid}", ['titulo' => 'Novo título', 'texto' => 'Outro texto.', 'ativo' => 1, 'frequencia' => 'sempre'])
        ->assertSessionHasNoErrors();
    expect($aviso->fresh()->versao)->toBe(2);

    $this->patch("/painel/site/avisos/{$aviso->uuid}/alternar");
    expect($aviso->fresh()->ativo)->toBeFalse();

    $this->delete("/painel/site/avisos/{$aviso->uuid}");
    expect(AvisoNoSite::count())->toBe(0)->and(AvisoNoSite::withTrashed()->count())->toBe(1);

    $this->post("/painel/site/avisos/{$aviso->uuid}/restaurar");
    expect(AvisoNoSite::count())->toBe(1);
});

it('recusa link de botão perigoso', function () {
    $this->actingAs(contaDoAviso(Perfis::ADMINISTRADOR));

    $this->post('/painel/site/avisos', [
        'titulo' => 'X', 'texto' => 'Y', 'ativo' => 1, 'frequencia' => 'sempre',
        'botao_rotulo' => 'Clique', 'botao_link' => 'javascript:alert(1)',
    ])->assertSessionHasErrors('botao_link');

    expect(AvisoNoSite::count())->toBe(0);
});

it('exige login e a permissão de gerenciar para gravar', function () {
    $this->get('/painel/site/avisos')->assertRedirect(route('login'));

    $this->actingAs(contaDoAviso(Perfis::REDACAO));
    $this->get('/painel/site/avisos')->assertForbidden();
    $this->post('/painel/site/avisos', ['titulo' => 'X', 'texto' => 'Y'])->assertForbidden();
    expect(AvisoNoSite::count())->toBe(0);
});

it('site sem aviso não carrega nada do painel', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->not->toContain('aviso-no-site')
        ->and($html)->not->toContain('--aviso-fundo');
});

it('site com aviso entrega os dados e o módulo, dentro da CSP', function () {
    avisoNoAr(['titulo' => 'Recesso </script>']);

    $resposta = $this->get('/')->assertOk();
    $html = $resposta->getContent();

    expect($html)->toContain('<script type="application/json" id="aviso-no-site-dados">')
        ->and($html)->toContain('type="module" src="/_aviso-no-site/painel.js?v=')
        ->and($html)->toContain('--aviso-fundo')
        ->and($html)->toContain('data-site="urbisdev"')
        ->and($html)->not->toContain('Recesso </script>');

    // O módulo é do próprio site: `script-src 'self'` basta, sem abrir a CSP.
    expect($resposta->headers->get('Content-Security-Policy'))->toContain("script-src 'self'")
        ->not->toContain('unsafe-eval');

    $this->get('/_aviso-no-site/painel.js')->assertOk();
});

it('o aviso desligado ou fora do período não sai', function () {
    avisoNoAr(['ativo' => false]);
    avisoNoAr(['titulo' => 'Passado', 'inicio' => '2020-01-01 00:00', 'fim' => '2020-01-02 00:00']);

    expect($this->get('/')->getContent())->not->toContain('aviso-no-site-dados');
});

it('o aviso com imagem própria leva a arte e a descrição ao site', function () {
    $this->actingAs(contaDoAviso(Perfis::ADMINISTRADOR));
    Illuminate\Support\Facades\Storage::fake('public');

    $this->post('/painel/site/avisos', [
        'titulo' => 'Feliz Ano Novo', 'texto' => 'Que venha 2027!', 'ativo' => 1, 'frequencia' => 'sempre',
        'imagem' => Illuminate\Http\UploadedFile::fake()->image('arte.jpg', 1200, 750),
        'imagem_alt' => 'Fogos sobre a cidade',
    ])->assertSessionHasNoErrors();

    auth()->logout();
    expect($this->get('/')->getContent())->toContain('Fogos sobre a cidade')->toContain('"largura":1200');
});
