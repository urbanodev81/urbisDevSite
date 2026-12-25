<?php

namespace App\Support\Alertas;

use PDOException;
use Throwable;

/**
 * O que de um erro pode SAIR do servidor, por e-mail ou para o Sócrates (pendência 312).
 *
 * A mensagem de um erro de banco traz o SQL com os valores preenchidos: nome, CPF,
 * texto de prontuário. Ela fica no log do servidor; para fora vão o código do erro
 * (SQLSTATE) e o ponto do nosso código. Os outros erros saem com a mensagem inteira.
 *
 * Arquivo idêntico nos repositórios do ecossistema. Se mudar aqui, mude nos outros.
 */
final class ErroParaFora
{
    public static function mensagem(Throwable $e): string
    {
        $codigo = self::codigoDoBanco($e);

        return $codigo === null
            ? $e->getMessage()
            : "Erro de banco (SQLSTATE {$codigo}) em ".self::local($e).'. Mensagem completa só no log do servidor.';
    }

    /** O endereço sem a query string, que pode trazer busca, e-mail ou token. */
    public static function url(): string
    {
        return app()->runningInConsole() ? 'cli' : request()->url();
    }

    /** O primeiro ponto do nosso código: todo erro de SQL nasce na mesma linha do `vendor/`. */
    public static function local(Throwable $e): string
    {
        $raiz = base_path().DIRECTORY_SEPARATOR;

        foreach ([['file' => $e->getFile(), 'line' => $e->getLine()], ...$e->getTrace()] as $ponto) {
            $arquivo = $ponto['file'] ?? '';
            if (str_starts_with($arquivo, $raiz) && ! str_starts_with($arquivo, $raiz.'vendor'.DIRECTORY_SEPARATOR)) {
                return substr($arquivo, strlen($raiz)).':'.($ponto['line'] ?? 0);
            }
        }

        return str_replace($raiz, '', $e->getFile()).':'.$e->getLine();
    }

    /** A pilha só com arquivo e linha: a do PHP traz o começo dos argumentos, e um CPF cabe inteiro. */
    public static function pilha(Throwable $e): string
    {
        $linhas = [];
        foreach ($e->getTrace() as $i => $ponto) {
            $linhas[] = "#{$i} ".str_replace(base_path().DIRECTORY_SEPARATOR, '', $ponto['file'] ?? '[interno]')
                .':'.($ponto['line'] ?? 0).' '.($ponto['class'] ?? '').($ponto['type'] ?? '').$ponto['function'].'()';
        }

        return implode("\n", $linhas);
    }

    /** O SQLSTATE, ou null se não é erro de banco. Olha a cadeia: a tela Blade embrulha o erro e copia a mensagem. */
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
}
