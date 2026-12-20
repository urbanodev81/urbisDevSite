# urbisdev.tech

O site da Urbano Dev e o painel que o alimenta.

**Comece por [`docs/manual/`](docs/manual/README.md)**: como funciona por dentro, como
continuar e ampliar, e a referência de classes, banco, rotas e telas. Regras e armadilhas:
`CLAUDE.md`.

## Stack

- **Laravel 13**, PHP 8.4, dentro de `src/`
- **Site público:** Blade, CSS e JavaScript puros, sem build
- **Painel** (`/painel`): Inertia 3, Vue 3 e Tailwind 3
- **PostgreSQL** próprio, Nginx, PHP-FPM e Mailpit em Docker
- **Altcha**: captcha hospedado por nós

## Rodar

```bash
echo 'DB_PASSWORD=urbisdev_local' > .env        # uma vez
docker compose up -d --build                    # http://localhost:8109
docker compose exec -u www-data app php artisan migrate
(cd src && npm ci && npm run build)             # só o painel precisa
```

E-mails de teste: <http://localhost:8027>.

## Pastas

```
.
├── docker-compose*.yml    contêineres (o override é só do ambiente local)
├── Dockerfile, nginx*.conf
├── infra/                 configuração do servidor
├── docs/manual/           o manual
└── src/                   o Laravel
    ├── app/Support/       de onde as páginas leem cada conteúdo
    ├── resources/views/   site público
    └── resources/js/      painel
```

## Publicar

Push na `prod` publica. Passo a passo no manual.
