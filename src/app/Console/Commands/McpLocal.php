<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Laravel\Mcp\Server\Registrar;

/**
 * Servidor MCP do painel pela entrada e saída padrão (18/12/2026, F6). Quem
 * chama é o Claude Code, por ssh: quem tem a chave da VPS já tem o banco,
 * então a autenticação é a do ssh, e o e-mail só diz em nome de quem as
 * permissões do painel valem. Conta inexistente ou desativada: não sobe.
 *
 *   ssh urbisdev-vps 'docker exec -i urbisdev-site php artisan urbisdev:mcp ricardo@...'
 *
 * Nada no stdout além do protocolo: qualquer linha a mais quebra o JSON-RPC
 * do cliente. Erro vai para o stderr.
 */
class McpLocal extends Command
{
    protected $signature = 'urbisdev:mcp {email : e-mail da conta do painel em nome de quem o servidor responde}';

    protected $description = 'Sobe o servidor MCP do painel (só leitura) pelo stdio, em nome de uma conta';

    public function handle(Registrar $registrar): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || ! $user->ativo) {
            fwrite(STDERR, "Conta não encontrada ou desativada.\n");

            return self::FAILURE;
        }

        Auth::setUser($user);

        $servidor = $registrar->getLocalServer('urbisdev');
        $servidor();

        return self::SUCCESS;
    }
}
