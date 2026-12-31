<?php

declare(strict_types=1);

use App\Models\Contato;
use App\Models\User;
use App\Support\DemonstracaoDeChamados;
use App\Support\Perfis;
use Database\Seeders\PerfisESeguranca;
use Illuminate\Support\Facades\Mail;

/**
 * A central de chamados (30/12/2026, pendência 324): a ficha curta, o bilhete
 * para o outro endereço e o contato que nunca sai daqui.
 */
beforeEach(function () {
    config([
        'demo_chamados.url' => 'https://demo.teste',
        'demo_chamados.segredo' => 'segredo-de-teste',
        'demonstracoes.chamados.pronta' => true,
    ]);
    Mail::fake();
});

function fichaCurta(array $extra = []): array
{
    return ['name' => 'Rita Teste', 'contato' => 'rita@exemplo.com', 'ramo' => 'predial', 'consent' => '1', 'captcha_token' => CAPTCHA_DE_TESTE, ...$extra];
}

function enviarFicha(array $extra = [])
{
    return test()->from('/demonstracoes/chamados')->post('/demonstracoes/chamados/liberar', fichaCurta($extra));
}

it('sem as duas variáveis a demonstração não existe', function () {
    config(['demo_chamados.url' => '', 'demonstracoes.chamados.pronta' => false]);

    $this->get('/demonstracoes/chamados')->assertNotFound();
    $this->get('/demonstracoes')->assertOk()->assertDontSee('/demonstracoes/chamados');
    $this->withSession(['demos_liberadas' => ['chamados']])->get('/demonstracoes/chamados/entrar')->assertNotFound();
    enviarFicha()->assertNotFound();
});

it('mostra as telas e a ficha, sem nome de produto', function () {
    $resposta = $this->get('/demonstracoes/chamados')->assertOk()->assertSee('E-mail ou WhatsApp')->assertDontSee('chamados/entrar');

    expect($resposta->getContent())->not->toMatch('/boot ?help ?desk/i');
    preg_match_all('#/demos/chamados/[a-z-]+\.webp#', $resposta->getContent(), $telas);
    // Cada tela: a grande e a reduzida, nos dois temas.
    expect($telas[0])->toHaveCount(count(DemonstracaoDeChamados::TELAS) * 4);
    foreach ($telas[0] as $tela) {
        expect(public_path($tela))->toBeFile();
    }
});

it('mostra as telas antes da ficha, e o botão de entrar no topo para quem já liberou', function () {
    $this->get('/demonstracoes/chamados')->assertSeeInOrder(['Veja o sistema por dentro', 'Contratos', '<dialog', 'id="porta"'], false);

    enviarFicha();
    $this->get('/demonstracoes/chamados')->assertSeeInOrder(['id="ferramenta"', 'Veja o sistema por dentro'], false)->assertDontSee('id="porta"', false);
});

it('basta o e-mail, e o contato fica guardado com o ramo', function () {
    enviarFicha()->assertRedirect('/demonstracoes/chamados#ferramenta');

    $c = Contato::sole();
    expect($c->email)->toBe('rita@exemplo.com')->and($c->telefone)->toBeNull()
        ->and($c->ramo)->toBe('Manutenção predial')->and($c->demo)->toBe('chamados')
        ->and($c->email_enviado_em)->not->toBeNull();
    $this->get('/demonstracoes/chamados')->assertSee('/demonstracoes/chamados/entrar');
});

it('basta o WhatsApp, e "Outro" guarda o que a pessoa escreveu', function (string $numero) {
    enviarFicha(['contato' => $numero, 'ramo' => 'outro', 'ramo_outro' => 'Lavanderias'])->assertSessionHasNoErrors();

    $c = Contato::sole();
    expect($c->email)->toBeNull()->and($c->telefone)->toBe($numero)->and($c->ramo)->toBe('Outro: Lavanderias')
        ->and($c->email_enviado_em)->not->toBeNull();
})->with(['(21) 99999-0000', '+55 21 99999-0000', '2133334444']);

it('recusa canal torto e ramo fora da lista', function (array $extra, string $campo) {
    enviarFicha($extra)->assertSessionHasErrors($campo);
    expect(Contato::count())->toBe(0);
})->with([
    'sem DDD' => [['contato' => '99999-000'], 'contato'],
    'texto' => [['contato' => 'me liga'], 'contato'],
    'e-mail torto' => [['contato' => 'rita@'], 'contato'],
    'lista' => [['contato' => ['a']], 'contato'],
    'ramo inventado' => [['ramo' => 'foguetes'], 'ramo'],
    'captcha' => [['captcha_token' => 'robo'], 'captcha_token'],
    'sem aceite' => [['consent' => ''], 'consent'],
]);

it('sem a ficha, a entrada volta para a página', function () {
    $this->get('/demonstracoes/chamados/entrar')->assertRedirect('/demonstracoes/chamados#porta');
});

it('o bilhete segue o formato combinado e não leva dado de ninguém', function () {
    enviarFicha();
    $this->freezeTime();

    $destino = $this->get('/demonstracoes/chamados/entrar')->assertRedirect()->headers->get('Location');

    expect($destino)->toMatch('#^https://demo\.teste/demonstracao\?bilhete=\d{10}\.[A-Za-z0-9]{32}\.[a-f0-9]{64}$#')
        ->not->toContain('rita');
    [$expira, $codigo, $assinatura] = explode('.', explode('bilhete=', $destino)[1]);
    expect((int) $expira)->toBe(now()->getTimestamp() + 600)
        ->and($assinatura)->toBe(hash_hmac('sha256', $expira.'.'.$codigo, 'segredo-de-teste'));

    // Vale uma vez só: cada entrada leva um novo.
    expect($this->get('/demonstracoes/chamados/entrar')->headers->get('Location'))->not->toBe($destino);
});

it('cada contato entra até 20 vezes por dia, mesmo em outra sessão', function () {
    enviarFicha();
    foreach (range(1, 20) as $i) {
        // O limite por minuto é outro.
        if ($i % 6 === 0) {
            $this->travel(61)->seconds();
        }
        expect($this->get('/demonstracoes/chamados/entrar')->headers->get('Location'))->toStartWith('https://demo.teste/');
    }
    $this->travel(2)->minutes();
    $this->get('/demonstracoes/chamados/entrar')->assertRedirect('/demonstracoes/chamados#ferramenta');
    $this->get('/demonstracoes/chamados')->assertSee('Foram muitas entradas hoje');

    $this->flushSession();
    enviarFicha(['contato' => 'RITA@exemplo.com'])->assertSessionHasNoErrors();
    $this->get('/demonstracoes/chamados/entrar')->assertRedirect('/demonstracoes/chamados#ferramenta');

    $this->flushSession();
    enviarFicha(['contato' => 'outra@exemplo.com']);
    expect($this->get('/demonstracoes/chamados/entrar')->headers->get('Location'))->toStartWith('https://demo.teste/');

    $this->travel(25)->hours();
    $this->flushSession();
    enviarFicha();
    expect($this->get('/demonstracoes/chamados/entrar')->headers->get('Location'))->toStartWith('https://demo.teste/');
});

it('o painel abre e exporta quem deixou só o WhatsApp', function () {
    $this->seed(PerfisESeguranca::class);
    enviarFicha(['contato' => '(21) 99999-0000']);
    $base = ['origem' => 'demonstracao', 'nome' => 'X', 'consentimento_em' => now()];
    Contato::create([...$base, 'telefone' => '+55 21 99999-0000']);
    Contato::create([...$base, 'telefone' => '(21) 98888-0000']);
    Contato::create([...$base, 'telefone' => '(21) 99999-0000', 'email' => 'outra@exemplo.com']);

    $conta = User::create(['name' => 'Conta', 'email' => 'conta@teste.local', 'password' => 'senha-de-teste-123', 'ativo' => true, 'email_verified_at' => now()]);
    $conta->syncRoles([Perfis::REDACAO]);
    $c = Contato::where('nome', 'Rita Teste')->sole();

    $this->actingAs($conta)->get('/painel/contatos')->assertOk();
    $this->actingAs($conta)->get('/painel/contatos/'.$c->uuid)->assertOk()
        ->assertInertia(fn ($p) => $p->where('contato.email', null)->where('contato.whatsapp', '5521999990000')->where('contato.ramo', 'Manutenção predial'));
    expect($this->actingAs($conta)->get('/painel/contatos/'.$c->uuid.'/exportar')->assertOk()->json('registros'))->toHaveCount(2);
});
