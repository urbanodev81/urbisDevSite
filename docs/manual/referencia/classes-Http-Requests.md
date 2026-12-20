# Classes: Http/Requests

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

2 classes. Índice geral em [README.md](README.md).

Pastas: [app/Http/Requests](#apphttprequests) · [app/Http/Requests/Auth](#apphttprequestsauth)

## app/Http/Requests

### ProfileUpdateRequest

`ProfileUpdateRequest.php:15`

Nome e e-mail da própria conta (03/11/2026). O `ProfileController` do molde a importava, mas o arquivo não veio para o Duo — lá, salvar o perfil dá 500.

- Campos validados: `name`, `email`
- Usada por: `ProfileController`

## app/Http/Requests/Auth

### LoginRequest

`LoginRequest.php:17`

- Campos validados: `email`, `password`, `captcha_token`
- `authenticate()`: Attempt to authenticate the request's credentials.
- `ensureIsNotRateLimited()`: Ensure the login request is not rate limited.
- `throttleKey()`: Get the rate limiting throttle key for the request.
- `throttleKeyPorIdentidade()`: A conta, sem a origem. O por-IP sozinho deixava quem tem vários endereços seguir tentando a mesma conta (molde do USI, 29/09/2026).
- Usada por: `AuthenticatedSessionController`
