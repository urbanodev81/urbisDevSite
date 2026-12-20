# Classes: Http/Middleware

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

3 classes. Índice geral em [README.md](README.md).

## app/Http/Middleware

### ExigirSegundoFator

`ExigirSegundoFator.php:23`

Segundo fator obrigatório para o perfil administrador — decisão do Ricardo em 10/10/2026. É a conta que cria e apaga as outras, muda o site e lê a trilha de auditoria.

- Métodos: `handle()`
- Usada por: `bootstrap/app.php`

### HandleInertiaRequests

`HandleInertiaRequests.php:9` · estende `Middleware`

- `version()`: Determine the current asset version.
- `share()`: Define the props that are shared by default.
- Usada por: `bootstrap/app.php`

### SecurityHeaders

`SecurityHeaders.php:49`

Cabeçalhos de segurança do site — até 29/09/2026 ele não mandava nenhum (pendência 134), e os produtos da casa mandam todos.

- Métodos: `handle()`
- Usada por: `bootstrap/app.php`
