<?php

declare(strict_types=1);

use App\Models\Auditoria;
use App\Models\Configuracao;
use App\Models\User;
use App\Support\ConfiguracaoDoSite;
use App\Support\Perfis;
use Database\Seeders\PerfisESeguranca;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Configuração do site (bloco 4a da 246, 06/11/2026). O que se prova: o valor
 * gravado aparece em todo lugar que antes tinha o texto copiado (home, rodapé,
 * JSON-LD, llms.txt, privacidade, blog); vazio volta ao texto de sempre; chave
 * fora do catálogo não grava; só o administrador mexe. O "banco fora" fica no
 * `SitePublicoSemBancoTest`, que pede as mesmas páginas sem conexão.
 */
beforeEach(function () {
    $this->seed(PerfisESeguranca::class);
    ConfiguracaoDoSite::esquecer();
});

function contaDoSite(string $perfil): User
{
    $usuario = User::create([
        'name' => 'Conta '.$perfil,
        'email' => 'config-'.$perfil.'@teste.local',
        'password' => 'senha-de-teste-123',
        'ativo' => true,
        'email_verified_at' => now(),
    ]);
    $usuario->syncRoles([$perfil]);

    return $usuario;
}

it('sem nada gravado, o site mostra o texto de sempre', function () {
    $this->get('/')->assertOk()
        ->assertSee('Sites e sistemas <em>para o seu negócio</em>.', false)
        ->assertSee('contato@urbisdev.tech')
        ->assertSee('wa.me/5511976862551', false)
        ->assertDontSee('class="s-ig"', false)
        ->assertDontSee('class="s-fb"', false);   // Facebook nasce vazio (doc 44 do Sócrates)
    $this->get('/llms.txt')->assertSee('+55 11 97686-2551');
});

it('o administrador grava, e o valor aparece em todo lugar', function () {
    $admin = contaDoSite(Perfis::ADMINISTRADOR);

    $this->actingAs($admin)->get('/painel/site/configuracoes')->assertOk()
        ->assertInertia(fn ($p) => $p->component('Painel/Configuracoes/Editar')->has('grupos.contato'));

    $this->actingAs($admin)->put('/painel/site/configuracoes', ['valores' => [
        'contato.email' => 'ola@exemplo.com',
        'contato.whatsapp' => '5521988887777',
        'redes.instagram' => 'https://instagram.com/urbisdev',
        'empresa.descricao' => 'Descrição nova da casa.',
        'home.hero_titulo' => 'Título <b>novo</b> com *destaque*',
        'home.contato_texto' => '',
    ]])->assertSessionHasNoErrors()->assertSessionHas('sucesso');

    $home = $this->get('/')->assertOk();
    $home->assertSee('mailto:ola@exemplo.com', false)
        ->assertSee('wa.me/5521988887777', false)
        ->assertSee('https://instagram.com/urbisdev', false)
        ->assertSee('https://www.youtube.com/@urbisDevTech', false)   // canal vem preenchido
        ->assertSee('+55 21 98888-7777')                       // JSON-LD
        ->assertSee('Descrição nova da casa.')
        // HTML digitado sai escapado; só o *destaque* vira <em>.
        ->assertSee('Título &lt;b&gt;novo&lt;/b&gt; com <em>destaque</em>', false)
        ->assertDontSee('contato@urbisdev.tech')
        // Vazio volta ao texto de sempre.
        ->assertSee('Conte pra gente o que você precisa.');

    $this->get('/llms.txt')->assertSee('ola@exemplo.com')->assertSee('+55 21 98888-7777')->assertSee('Descrição nova da casa.');
    $this->get('/privacidade')->assertSee('ola@exemplo.com');

    expect(Auditoria::where('auditavel_type', Configuracao::class)->count())->toBeGreaterThan(0);
});

it('o Facebook preenchido aparece nas redes e no sameAs; vazio some', function () {
    $admin = contaDoSite(Perfis::ADMINISTRADOR);

    $this->actingAs($admin)->put('/painel/site/configuracoes', ['valores' => [
        'redes.facebook' => 'https://www.facebook.com/urbisdev',
    ]])->assertSessionHasNoErrors();

    $this->get('/')->assertOk()
        ->assertSee('class="s-fb" href="https://www.facebook.com/urbisdev"', false)
        // sameAs do JSON-LD (barras sem escape): entra depois do YouTube.
        ->assertSee('"https://www.youtube.com/@urbisDevTech","https://www.facebook.com/urbisdev"', false);

    $this->actingAs($admin)->put('/painel/site/configuracoes', ['valores' => [
        'redes.facebook' => '',
    ]])->assertSessionHasNoErrors();

    $this->get('/')->assertDontSee('class="s-fb"', false);
});

it('recusa WhatsApp fora do formato e endereço sem https', function () {
    $this->actingAs(contaDoSite(Perfis::ADMINISTRADOR))->put('/painel/site/configuracoes', ['valores' => [
        'contato.whatsapp' => '(11) 97686-2551',
        'redes.linkedin' => 'javascript:alert(1)',
    ]])->assertSessionHasErrors(['valores.contato.whatsapp' => 'Só números, começando por 55 e o DDD. Ex.: 5511976862551.', 'valores.redes.linkedin' => 'Use o endereço completo, começando por https://.']);

    expect(Configuracao::count())->toBe(0);
});

it('chave fora do catálogo não é gravada', function () {
    $this->actingAs(contaDoSite(Perfis::ADMINISTRADOR))->put('/painel/site/configuracoes', ['valores' => [
        'contato.zap' => '5511999990000',
    ]]);

    expect(Configuracao::where('chave', 'contato.zap')->exists())->toBeFalse();
});

it('a redação não abre nem grava a configuração', function () {
    $redacao = contaDoSite(Perfis::REDACAO);

    $this->actingAs($redacao)->get('/painel/site/configuracoes')->assertForbidden();
    $this->actingAs($redacao)->put('/painel/site/configuracoes', ['valores' => ['contato.email' => 'x@y.com']])->assertForbidden();
});

it('a imagem de compartilhamento vem do pacote em 1200x630 e troca a do site; remover solta o uso sem apagar', function () {
    Storage::fake('public');
    $admin = contaDoSite(Perfis::ADMINISTRADOR);

    $uuid = $this->actingAs($admin)->postJson('/painel/midia/imagens', ['arquivo' => UploadedFile::fake()->image('og.png', 1600, 1200), 'perfil' => 'capa'])
        ->assertCreated()->json('uuid');
    $this->post('/painel/site/configuracoes/imagem/empresa.imagem_og', ['uuid' => $uuid])->assertSessionHasNoErrors();

    $caminho = ConfiguracaoDoSite::valor('empresa.imagem_og');
    expect($caminho)->toStartWith('midias/')->toEndWith('.jpg');
    [$largura, $altura] = getimagesizefromstring(Storage::disk('public')->get($caminho));
    expect([$largura, $altura])->toBe([1200, 630])
        ->and(\UrbanoDev\Midia\Models\MidiaUso::query()->count())->toBe(1);
    $this->get('/')->assertSee(Storage::disk('public')->url($caminho), false);

    // Remover volta ao arquivo de sempre; o enviado fica (a faxina decide).
    $this->post('/painel/site/configuracoes/imagem/empresa.imagem_og', ['remover' => true]);
    Storage::disk('public')->assertExists($caminho);
    expect(\UrbanoDev\Midia\Models\MidiaUso::query()->count())->toBe(0);
    $this->get('/')->assertSee('og-urbisdev.png', false);
});

it('imagem que não é de compartilhamento ou chave que não é imagem são recusadas', function () {
    Storage::fake('public');
    $admin = contaDoSite(Perfis::ADMINISTRADOR);

    $foto = $this->actingAs($admin)->postJson('/painel/midia/imagens', ['arquivo' => UploadedFile::fake()->image('og.png', 1600, 1200), 'perfil' => 'foto'])
        ->assertCreated()->json('uuid');
    $this->post('/painel/site/configuracoes/imagem/empresa.imagem_og', ['uuid' => $foto])->assertSessionHasErrors('uuid');
    $this->post('/painel/site/configuracoes/imagem/empresa.imagem_og', [])->assertSessionHasErrors('uuid');
    $this->post('/painel/site/configuracoes/imagem/contato.email', ['uuid' => $foto])->assertNotFound();
});

it('a migration do lema novo troca só o lema antigo gravado', function (string $gravado, string $depois) {
    Configuracao::create(['chave' => 'home.hero_titulo', 'valor' => $gravado, 'grupo' => 'home']);

    (require database_path('migrations/2026_12_17_100000_lema_novo_do_topo.php'))->up();

    expect(Configuracao::where('chave', 'home.hero_titulo')->value('valor'))->toBe($depois)
        ->and(ConfiguracaoDoSite::valor('home.hero_titulo'))->toBe($depois);

    // A memória estática sobrevive entre testes: sem isto, o próximo lê este lema.
    ConfiguracaoDoSite::esquecer();
})->with([
    'o antigo vira o novo' => ['Software que resolve *problemas reais*.', 'Sites e sistemas *para o seu negócio*.'],
    'texto do painel fica' => ['Outro lema *escrito à mão*.', 'Outro lema *escrito à mão*.'],
]);
