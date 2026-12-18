<?php

use App\Mcp\Servers\PainelServer;
use Laravel\Mcp\Facades\Mcp;

/*
 * Servidor MCP do painel (18/12/2026), só leitura e só local: o Claude entra
 * pelo ssh da VPS com `php artisan urbisdev:mcp <email>`. Não há `Mcp::web`
 * de propósito — nenhum endpoint novo na internet. Decisão:
 * CLAUDE.md, § "O MCP do painel".
 */
Mcp::local('urbisdev', PainelServer::class);
