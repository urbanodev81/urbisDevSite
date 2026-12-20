# Classes: Console

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

5 classes. Índice geral em [README.md](README.md).

## app/Console/Commands

### CriarUsuario

`CriarUsuario.php:26`

Cria a PRIMEIRA conta, em produção. Existe porque o `DatabaseSeeder` não cria administrador em produção — seeder com senha conhecida é uma porta com a chave embaixo do tapete, e ela sobrevive por meses porque ninguém lembra que existe.

- Comando: `php artisan usuarios:criar {--nome=} {--email=} {--perfil=administrador}`
- Métodos: `handle()`

### EntregarOutboxDoSocrates

`EntregarOutboxDoSocrates.php:19`

Entrega ao Sócrates o que ficou parado na outbox — 04/11/2026 (veio do molde).

- Comando: `php artisan socrates:entregar-outbox`
- Métodos: `handle()`

### ExpurgarPorRetencao

`ExpurgarPorRetencao.php:27`

Expurgo por retenção — LGPD art. 15 e 16 (04/11/2026, bloco 2 da 246).

- Comando: `php artisan lgpd:expurgo {--dry-run : Só conta o que seria apagado}`
- Métodos: `handle()`

### ImportarTextosDoBlog

`ImportarTextosDoBlog.php:33`

Traz os `.md` de `resources/blog` para o banco (bloco 3a da 246; decisão do Ricardo de 04/11/2026: "importar e manter .md").

- Comando: `php artisan blog:importar {--executar : grava de verdade; sem isto, só mostra} {--atualizar=* : slug já importado que deve ser reescrito a partir do .md} {--forcar : com --atualizar, reescreve mesmo se foi editado no painel}`
- Métodos: `handle()`

### McpLocal

`McpLocal.php:23`

Servidor MCP do painel pela entrada e saída padrão (18/12/2026, F6). Quem chama é o Claude Code, por ssh: quem tem a chave da VPS já tem o banco, então a autenticação é a do ssh, e o e-mail só diz em nome de quem as permissões do painel valem. Conta inexistente ou desativada: não sobe.

- Comando: `php artisan urbisdev:mcp {email : e-mail da conta do painel em nome de quem o servidor responde}`
- Métodos: `handle()`
