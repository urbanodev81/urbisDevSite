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

    $this->patch("/painel/site/avisos/{$aviso->uuid}/alternar", ['ativo' => false]);
    expect($aviso->fresh()->ativo)->toBeFalse();

    // A segunda aba, que ainda mostra "Desligar", não pode religar.
    $this->patch("/painel/site/avisos/{$aviso->uuid}/alternar", ['ativo' => false]);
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

it('texto no limite com quebras de linha do navegador é aceito, e salvar igual não sobe a versão', function () {
    $this->actingAs(contaDoAviso(Perfis::ADMINISTRADOR));
    $texto = str_repeat('a', 593)."\n\n\n\n\nbb";
    $aviso = avisoNoAr(['texto' => $texto]);

    $this->post("/painel/site/avisos/{$aviso->uuid}", [
        'titulo' => $aviso->titulo, 'texto' => str_replace("\n", "\r\n", $texto), 'ativo' => 1, 'frequencia' => 'intervalo',
    ])->assertSessionHasNoErrors();

    expect($aviso->fresh()->texto)->toBe($texto)->and($aviso->fresh()->versao)->toBe(1);
});

it('criar, mudar, arquivar e restaurar ficam na trilha de auditoria', function () {
    $conta = contaDoAviso(Perfis::ADMINISTRADOR);
    $this->actingAs($conta);
    $aviso = avisoNoAr();
    $trilha = fn () => App\Models\Auditoria::where('auditavel_type', App\Models\AvisoDoSite::class)->where('auditavel_id', $aviso->id);

    $this->post("/painel/site/avisos/{$aviso->uuid}", ['titulo' => 'Novo', 'texto' => $aviso->texto, 'ativo' => 1, 'frequencia' => 'sempre'])
        ->assertSessionHasNoErrors();
    $this->delete("/painel/site/avisos/{$aviso->uuid}");
    $this->post("/painel/site/avisos/{$aviso->uuid}/restaurar");

    $titulo = $trilha()->where('campo', 'titulo')->sole();
    expect([$titulo->de, $titulo->para, $titulo->user_id])->toBe(['Recesso de fim de ano', 'Novo', $conta->id]);
    $frequencia = $trilha()->where('campo', 'frequencia')->sole();
    expect([$frequencia->de, $frequencia->para])->toBe(['intervalo', 'sempre']);
    expect($trilha()->pluck('evento')->unique()->all())->toContain('criado', 'alterado', 'removido', 'restaurado');

    $this->get('/painel/auditoria')->assertOk();
});

it('a visita seguinte não consulta o banco, e gravar limpa na hora', function () {
    $consultas = 0;
    Illuminate\Support\Facades\DB::listen(function ($q) use (&$consultas) {
        $consultas += str_contains($q->sql, 'avisos_no_site') && str_starts_with($q->sql, 'select') ? 1 : 0;
    });

    $this->get('/')->assertOk();
    $this->get('/')->assertOk();
    expect($consultas)->toBe(1);

    $aviso = avisoNoAr();
    expect($this->get('/')->getContent())->toContain('aviso-no-site-dados');

    $aviso->update(['ativo' => false]);
    expect($this->get('/')->getContent())->not->toContain('aviso-no-site-dados');
});

it('com o banco travado, só uma visita espera; as outras abrem sem aviso', function () {
    avisoNoAr();
    Illuminate\Support\Facades\Cache::put('avisos-do-site.consultando', true, 60);

    expect($this->get('/')->assertOk()->getContent())->not->toContain('aviso-no-site-dados');
});
