# Classes: Rules

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

1 classe. Índice geral em [README.md](README.md).

## app/Rules

### Captcha

`Captcha.php:20` · implementa `ValidationRule`

O captcha das telas de entrada do painel (03/11/2026, pendência 246): o MESMO Altcha do formulário de contato (`App\Support\Captcha\Altcha`).

- Métodos: `rules()`, `validate()`
- Usada por: `LoginRequest`, `PasswordResetLinkController`, `config/services.php`
