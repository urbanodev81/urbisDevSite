# Referência do código

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

Para entender como as peças se juntam, leia antes [`../01-como-funciona.md`](../01-como-funciona.md).

## Números

| | |
|---|---|
| Laravel | v13.40.0 |
| PHP exigido | ^8.4 |
| Classes em `src/app/` | 107 (90% com comentário) |
| Páginas e componentes Vue | 52 |
| Views Blade | 43 |
| Migrations | 26 |
| Arquivos de teste | 34 |
| Rotas | 121 |

## Arquivos

| Arquivo | O que tem |
|---|---|
| [classes-Blog.md](classes-Blog.md) | 3 classes de `app/Blog` |
| [classes-Console.md](classes-Console.md) | 5 classes de `app/Console` |
| [classes-Enums.md](classes-Enums.md) | 1 classe de `app/Enums` |
| [classes-Http-Controllers.md](classes-Http-Controllers.md) | 36 classes de `app/Http/Controllers` |
| [classes-Http-Middleware.md](classes-Http-Middleware.md) | 3 classes de `app/Http/Middleware` |
| [classes-Http-Requests.md](classes-Http-Requests.md) | 2 classes de `app/Http/Requests` |
| [classes-Jobs.md](classes-Jobs.md) | 1 classe de `app/Jobs` |
| [classes-Mail.md](classes-Mail.md) | 1 classe de `app/Mail` |
| [classes-Mcp.md](classes-Mcp.md) | 8 classes de `app/Mcp` |
| [classes-Models.md](classes-Models.md) | 15 classes de `app/Models` |
| [classes-Providers.md](classes-Providers.md) | 1 classe de `app/Providers` |
| [classes-Rules.md](classes-Rules.md) | 1 classe de `app/Rules` |
| [classes-Services.md](classes-Services.md) | 4 classes de `app/Services` |
| [classes-Support.md](classes-Support.md) | 26 classes de `app/Support` |
| [telas.md](telas.md) | Páginas, componentes e views, e quem abre cada uma |
| [banco.md](banco.md) | Tabelas, colunas e ligações |
| [rotas.md](rotas.md) | Endereços, quem atende e a proteção |
| [comandos.md](comandos.md) | Comandos artisan e agenda |
| [variaveis.md](variaveis.md) | Variáveis do `.env` |

## Pacotes da casa

Código compartilhado entre os sistemas. A fonte fica em `~/dev/UrbanoDev/pacotes/<nome>`, cada um com README.

- `urbanodev/aviso-no-site` v0.2.2
- `urbanodev/blog` v0.7.0
- `urbanodev/financeiro` v0.1.0
- `urbanodev/midia` v0.2.4
- `urbanodev/visitas` v0.1.0

## Sem comentário no código

11 classes não dizem para que servem. As mais usadas primeiro, que são as que mais valem um comentário:

| Classe | Usada em | Arquivo |
|---|---|---|
| `Controller` | 35 | `src/app/Http/Controllers/Controller.php` |
| `AuthenticatedSessionController` | 1 | `src/app/Http/Controllers/Auth/AuthenticatedSessionController.php` |
| `ConfirmablePasswordController` | 1 | `src/app/Http/Controllers/Auth/ConfirmablePasswordController.php` |
| `NewPasswordController` | 1 | `src/app/Http/Controllers/Auth/NewPasswordController.php` |
| `PasswordController` | 1 | `src/app/Http/Controllers/Auth/PasswordController.php` |
| `PasswordResetLinkController` | 1 | `src/app/Http/Controllers/Auth/PasswordResetLinkController.php` |
| `ContactController` | 1 | `src/app/Http/Controllers/ContactController.php` |
| `UsuarioController` | 1 | `src/app/Http/Controllers/Painel/UsuarioController.php` |
| `ProfileController` | 1 | `src/app/Http/Controllers/ProfileController.php` |
| `HandleInertiaRequests` | 1 | `src/app/Http/Middleware/HandleInertiaRequests.php` |
| `LoginRequest` | 1 | `src/app/Http/Requests/Auth/LoginRequest.php` |
