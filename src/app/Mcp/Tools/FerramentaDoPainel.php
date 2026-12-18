<?php

declare(strict_types=1);

namespace App\Mcp\Tools;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

/**
 * Base das ferramentas do painel: cada uma diz qual permissão da tela ela
 * exige. Sem a permissão (ou com a conta desativada), a ferramenta não
 * aparece na lista, e quem chamar assim mesmo recebe erro.
 *
 * Cada chamada deixa rastro no log (quem, qual ferramenta, com quais
 * argumentos). A tabela `auditorias` é de alteração campo a campo e não
 * serve para leitura.
 */
abstract class FerramentaDoPainel extends Tool
{
    /** A permissão do painel que abre a tela equivalente. */
    abstract protected function permissao(): string;

    abstract protected function consultar(Request $request): Response;

    public function shouldRegister(Request $request): bool
    {
        return $this->pode($request->user());
    }

    public function handle(Request $request): Response
    {
        $user = $request->user();

        if (! $this->pode($user)) {
            return Response::error('Sem acesso: a tela equivalente do painel exige a permissão '.$this->permissao().'.');
        }

        Log::info('mcp.ferramenta', [
            'ferramenta' => $this->name(),
            'user_id' => $user->id,
            'argumentos' => $request->all(),
        ]);

        return $this->consultar($request);
    }

    private function pode(mixed $user): bool
    {
        return $user instanceof User && $user->ativo && $user->can($this->permissao());
    }

}
