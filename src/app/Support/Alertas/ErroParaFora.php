<?php

namespace App\Support\Alertas;

use Illuminate\Database\QueryException;
use Illuminate\Http\Client\RequestException;
use Illuminate\View\ViewException;
use PDOException;
use Throwable;

/**
 * O que de um erro pode SAIR do servidor, por e-mail ou para o Sócrates (pendência 312).
 *
 * A mensagem de um erro de banco traz o SQL com os valores preenchidos: nome, CPF,
 * texto de prontuário. A de um serviço externo traz o começo da resposta dele. As
 * duas ficam no log do servidor; para fora vão o código do erro e o ponto do nosso
 * código. Os outros erros saem com a mensagem inteira.
 *
 * Arquivo idêntico nos repositórios do ecossistema. Se mudar aqui, mude nos outros.
 */
final class ErroParaFora
{
    private const RESTO = '. Mensagem completa só no log do servidor.';

    public static function mensagem(Throwable $e): string
    {
        $onde = ' em '.self::local($e).self::tela($e);

        if (($codigo = self::codigoDoBanco($e)) !== null) {
            return "Erro de banco (SQLSTATE {$codigo}){$onde}".self::RESTO;
        }
        if (($status = self::statusDoServicoExterno($e)) !== null) {
            return "Serviço externo respondeu {$status}{$onde}".self::RESTO;
        }

        return $e->getMessage();
    }

    /**
     * Para o freio de repetição, nunca para fora: separa dois defeitos que a
     * mensagem acima deixou iguais. Do SQL entra o texto com `?`, sem os valores.
     */
    public static function chave(Throwable $e): string
    {
        $origem = self::origem($e);

        return md5($e::class.'|'.self::local($e).'|'.($origem instanceof QueryException
            ? $origem->getCode().$origem->getSql()
            : $e->getMessage()));
    }

    /** O endereço sem a query string e sem o segredo que vai no caminho (redefinir senha). */
    public static function url(): string
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return 'cli';
        }

        $url = request()->url();
        $rota = request()->route();
        foreach ($rota?->hasParameters() ? $rota->parameters() : [] as $nome => $valor) {
            if (is_string($valor) && $valor !== '' && preg_match('/token|hash|codigo|code|convite|assinatura/i', $nome) === 1) {
                $url = str_replace(['/'.$valor, '/'.rawurlencode($valor)], "/[{$nome}]", $url);
            }
        }

        return $url;
    }

    /** Método e caminho, com o mesmo cuidado. */
    public static function caminho(): string
    {
        $url = self::url();

        return $url === 'cli' ? 'cli' : request()->method().' /'.ltrim(substr($url, strlen(request()->getSchemeAndHttpHost())), '/');
    }

    /** O primeiro ponto do nosso código: todo erro de SQL nasce na mesma linha do `vendor/`. */
    public static function local(Throwable $e): string
    {
        $origem = self::origem($e);
        $raiz = base_path().DIRECTORY_SEPARATOR;

        foreach ([['file' => $origem->getFile(), 'line' => $origem->getLine()], ...$origem->getTrace()] as $ponto) {
            $arquivo = $ponto['file'] ?? '';
            // `storage/`: a tela Blade compilada, com nome embaralhado; quem a diz é `tela()`.
            if (str_starts_with($arquivo, $raiz) && preg_match('#^(vendor|storage)/#', substr($arquivo, strlen($raiz))) !== 1) {
                return substr($arquivo, strlen($raiz)).':'.($ponto['line'] ?? 0);
            }
        }

        return str_replace($raiz, '', $origem->getFile()).':'.$origem->getLine();
    }

    /** A pilha só com arquivo e linha: a do PHP traz o começo dos argumentos, e um CPF cabe inteiro. */
    public static function pilha(Throwable $e): string
    {
        $linhas = [];
        foreach (self::origem($e)->getTrace() as $i => $ponto) {
            $linhas[] = "#{$i} ".str_replace(base_path().DIRECTORY_SEPARATOR, '', $ponto['file'] ?? '[interno]')
                .':'.($ponto['line'] ?? 0).' '.($ponto['class'] ?? '').($ponto['type'] ?? '').$ponto['function'].'()';
        }

        return implode("\n", $linhas);
    }

    /** A exceção em que o defeito nasceu: a tela Blade embrulha o erro, e a pilha dela já não tem quem consultou. */
    private static function origem(Throwable $e): Throwable
    {
        $origem = $e;
        for ($atual = $e; $atual !== null; $atual = $atual->getPrevious()) {
            if ($atual instanceof QueryException || $atual instanceof RequestException) {
                return $atual;
            }
            if ($atual instanceof PDOException || $origem instanceof ViewException) {
                $origem = $atual;
            }
        }

        return $origem;
    }

    /** O nome da tela Blade em que o erro estourou, que o Laravel só escreve no fim da mensagem. */
    private static function tela(Throwable $e): string
    {
        $raiz = preg_quote(base_path().DIRECTORY_SEPARATOR, '#');

        return $e instanceof ViewException && preg_match('#\(View: '.$raiz.'([\w./-]+\.blade\.php)\)$#', $e->getMessage(), $m) === 1
            ? ", tela {$m[1]}"
            : '';
    }

    /** O SQLSTATE, ou null se não é erro de banco. Olha a cadeia e o texto: há quem embrulhe e copie a mensagem. */
    private static function codigoDoBanco(Throwable $e): ?string
    {
        for ($atual = $e; $atual !== null; $atual = $atual->getPrevious()) {
            if (preg_match('/SQLSTATE\[(\w{5})\]/', $atual->getMessage(), $m) === 1) {
                return $m[1];
            }
            if ($atual instanceof PDOException) {
                $codigo = (string) ($atual->errorInfo[0] ?? $atual->getCode());

                return preg_match('/^\w{5}$/', $codigo) === 1 ? $codigo : 'desconhecido';
            }
        }

        return null;
    }

    private static function statusDoServicoExterno(Throwable $e): ?int
    {
        for ($atual = $e; $atual !== null; $atual = $atual->getPrevious()) {
            if ($atual instanceof RequestException) {
                return $atual->response->status();
            }
            if (preg_match('/HTTP request returned status code (\d{3})/', $atual->getMessage(), $m) === 1) {
                return (int) $m[1];
            }
        }

        return null;
    }
}
