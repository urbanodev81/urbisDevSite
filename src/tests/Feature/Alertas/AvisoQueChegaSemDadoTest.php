<?php

use App\Support\Alertas\ErroParaFora;
use App\Support\Security\AlertaDeSeguranca;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks;
use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response as ClientResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\View\ViewException;

/**
 * O aviso ao operador chega (311, 313) e não leva dado de ninguém (312).
 * Nome, CPF e textos abaixo são inventados.
 */
beforeEach(function () {
    Cache::flush();
    config([
        'mail.default' => 'array',
        'alerts.email' => 'operador@example.test',
        'security_alerts.alert_email' => 'operador@example.test',
    ]);
    Mail::purge('array');
});

/** @return array<int, string> assunto e corpo de cada e-mail que saiu */
function emailsQueSairam(): array
{
    return Mail::mailer('array')->getSymfonyTransport()->messages()
        ->map(fn ($m) => $m->getOriginalMessage()->getSubject()."\n".$m->getOriginalMessage()->getTextBody()."\n".$m->getOriginalMessage()->getHtmlBody())
        ->all();
}

function erroDeBancoComDado(): QueryException
{
    $original = new PDOException('SQLSTATE[23505]: Unique violation: DETAIL: Key (cpf)=(123.456.789-09) already exists.');
    $original->errorInfo = ['23505', 7, 'DETAIL'];

    return new QueryException('pgsql', 'insert into pessoas (nome, cpf) values (?, ?)', ['Fulana de Teste', '123.456.789-09'], $original);
}

it('erro de banco avisa sem o SQL e sem os valores', function () {
    app()->detectEnvironment(fn () => 'production');
    report(erroDeBancoComDado());
    app()->detectEnvironment(fn () => 'testing');

    expect(emailsQueSairam())->toHaveCount(1)
        ->and(emailsQueSairam()[0])->toContain('SQLSTATE 23505')->toContain('AvisoQueChegaSemDadoTest.php:')
        ->not->toContain('Fulana')->not->toContain('123.456')->not->toContain('insert into');
});

it('vale também para o erro de banco embrulhado por outro, que copia a mensagem', function () {
    $banco = erroDeBancoComDado();
    $daTela = new ViewException($banco->getMessage().' (View: x.blade.php)', 0, 1, __FILE__, __LINE__, $banco);
    $semCadeia = new RuntimeException('Falhou: '.$banco->getMessage());

    expect(ErroParaFora::mensagem($daTela))->toContain('23505')->not->toContain('Fulana')
        ->and(ErroParaFora::mensagem($semCadeia))->toContain('23505')->not->toContain('Fulana')
        ->and(ErroParaFora::mensagem(new RuntimeException('Quebrou')))->toBe('Quebrou');
});

it('a pilha que sai não traz os argumentos', function () {
    $lancar = fn (string $cpf) => throw new RuntimeException('Quebrou');

    try {
        $lancar('123.456.789-09');
    } catch (RuntimeException $e) {
        expect(ErroParaFora::pilha($e))->toContain('AvisoQueChegaSemDadoTest.php:')->not->toContain('123.456');
    }
});

it('o alerta de segurança sai mesmo quando a resposta é erro', function (int $status) {
    AlertaDeSeguranca::avisar('teste.recusado', 'Pedido recusado', 'Teste da 311.');
    expect(emailsQueSairam())->toHaveCount(0);

    app(InvokeDeferredCallbacks::class)->terminate(Request::create('/'), new Response('', $status));

    expect(emailsQueSairam())->toHaveCount(1);
})->with([200, 401, 429, 500]);

it('erro numa tela diz a tela e o ponto que consultou, não quem a desenhou', function () {
    $banco = erroDeBancoComDado();
    $tela = base_path('resources/views/exemplo.blade.php');
    $daTela = new ViewException($banco->getMessage()." (View: {$tela})", 0, 1, base_path('vendor/x.php'), 1, $banco);

    expect(ErroParaFora::mensagem($daTela))->toContain('tela resources/views/exemplo.blade.php')
        ->and(ErroParaFora::local($daTela))->toBe(ErroParaFora::local($banco));
});

it('defeitos de banco diferentes no mesmo ponto não dividem o freio, e o mesmo com outro valor divide', function () {
    $erro = fn (string $sql, string $valor) => new QueryException('pgsql', $sql, [$valor], new PDOException('SQLSTATE[42P01]: '.$valor));
    [$a, $outroValor, $b] = [$erro('select a from x where n = ?', 'Fulana'), $erro('select a from x where n = ?', 'Beltrana'), $erro('select b from y where n = ?', 'Fulana')];

    expect(ErroParaFora::chave($a))->toBe(ErroParaFora::chave($outroValor))->not->toBe(ErroParaFora::chave($b));
});

it('a resposta de um serviço externo não vai na mensagem', function () {
    $erro = new RequestException(new ClientResponse(new Psr7Response(422, [], '{"cpf":"123.456.789-09"}')));

    expect(ErroParaFora::mensagem($erro))->toContain('422')->not->toContain('123.456')
        ->and(ErroParaFora::mensagem(new RuntimeException('Falhou: '.$erro->getMessage())))->toContain('422')->not->toContain('123.456');
});

it('o endereço sai sem a busca e sem o segredo do caminho', function () {
    $rota = Route::get('/teste-312/{id}/{token}', fn () => '');
    $pedido = Request::create('https://exemplo.test/teste-312/77/segredo-do-link?email=fulana@exemplo.test');
    $rota->bind($pedido);
    $pedido->setRouteResolver(fn () => $rota);
    app()->instance('request', $pedido);

    expect(ErroParaFora::url())->toBe('https://exemplo.test/teste-312/77/[token]')
        ->and(ErroParaFora::caminho())->toBe('GET /teste-312/77/[token]');
});
