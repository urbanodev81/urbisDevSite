# Variáveis de ambiente

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

Só o nome, onde é lida e o valor padrão no código. **O valor de verdade mora no `.env`, que nunca entra no git.** Coluna "No exemplo": se aparece no `.env.example`.

| Variável | Lida em | Padrão | No exemplo |
|---|---|---|---|
| `APP_DEBUG` | `config/app.php` | `false` | sim |
| `APP_ENV` | `config/app.php` | `'production'` | sim |
| `APP_KEY` | `config/app.php` |  | sim |
| `APP_MAINTENANCE_DRIVER` | `config/app.php` | `'file'` | não |
| `APP_MAINTENANCE_STORE` | `config/app.php` | `'database'` | não |
| `APP_NAME` | `config/app.php` | `'UrbisDev'` | sim |
| `APP_PREVIOUS_KEYS` | `config/app.php` | `''` | não |
| `APP_URL` | `config/app.php`, `config/filesystems.php` | `'https://urbisdev.tech'` | sim |
| `AUTH_GUARD` | `config/auth.php` | `'web'` | não |
| `AUTH_MODEL` | `config/auth.php` | `User::class` | não |
| `AUTH_PASSWORD_BROKER` | `config/auth.php` | (não mostrado) | não |
| `AUTH_PASSWORD_RESET_TOKEN_TABLE` | `config/auth.php` | (não mostrado) | não |
| `AUTH_PASSWORD_TIMEOUT` | `config/auth.php` | (não mostrado) | não |
| `AWS_ACCESS_KEY_ID` | `config/filesystems.php` |  | não |
| `AWS_BUCKET` | `config/filesystems.php` |  | não |
| `AWS_DEFAULT_REGION` | `config/filesystems.php` |  | não |
| `AWS_ENDPOINT` | `config/filesystems.php` |  | não |
| `AWS_SECRET_ACCESS_KEY` | `config/filesystems.php` |  | não |
| `AWS_URL` | `config/filesystems.php` |  | não |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `config/filesystems.php` | `false` | não |
| `BLOG_AUTOR_PADRAO` | `config/blog.php` | `'Ricardo Urbano'` | não |
| `CACHE_PREFIX` | `config/cache.php` | `'urbisdev_cache'` | não |
| `CACHE_STORE` | `config/cache.php` | `'file'` | não |
| `CAPTCHA_QA_BYPASS_TOKEN` | `config/services.php` |  | não |
| `DEMO_CHAMADOS_SEGREDO` | `config/demo_chamados.php`, `config/demonstracoes.php` | `''` | sim |
| `DEMO_CHAMADOS_URL` | `config/demo_chamados.php`, `config/demonstracoes.php` | `''` | sim |
| `DEMO_IA_TOKEN` | `config/demo_ia.php`, `config/demonstracoes.php` |  | sim |
| `DEMO_IA_URL` | `config/demo_ia.php`, `config/demonstracoes.php` |  | sim |
| `DOIS_FATORES_OBRIGATORIO` | `config/auth.php` | `true` | não |
| `FILESYSTEM_DISK` | `config/filesystems.php` | `'local'` | não |
| `FINANCEIRO_PIX_CHAVE` | `config/financeiro.php` |  | sim |
| `FINANCEIRO_PIX_CIDADE` | `config/financeiro.php` |  | sim |
| `FINANCEIRO_PIX_NOME` | `config/financeiro.php` |  | sim |
| `LINKEDIN_CLIENT_ID` | `config/services.php` |  | sim |
| `LINKEDIN_CLIENT_SECRET` | `config/services.php` |  | sim |
| `LINKEDIN_REDIRECT_URI` | `config/services.php` | `'/blog/entrar/linkedin/retorno'` | sim |
| `LOG_CHANNEL` | `config/logging.php` | `'stack'` | não |
| `LOG_LEVEL` | `config/logging.php` | `'debug'` | não |
| `LOG_STACK` | `config/logging.php` | `'single'` | não |
| `MAIL_ENCRYPTION` | `config/mail.php` | `'tls'` | sim |
| `MAIL_FROM_ADDRESS` | `config/mail.php` | `'contato@urbisdev.tech'` | sim |
| `MAIL_FROM_NAME` | `config/mail.php` | `'UrbisDev'` | sim |
| `MAIL_HOST` | `config/mail.php` | `'smtp.zoho.com'` | sim |
| `MAIL_LOG_CHANNEL` | `config/mail.php` |  | não |
| `MAIL_MAILER` | `config/mail.php` | `'log'` | sim |
| `MAIL_PASSWORD` | `config/mail.php` |  | sim |
| `MAIL_PORT` | `config/mail.php` | `587` | sim |
| `MAIL_USERNAME` | `config/mail.php` |  | sim |
| `MIDIA_CARREGAR_MIGRATIONS` | `config/midia.php` | `true` | não |
| `MIDIA_DISCO` | `config/midia.php` | `'public'` | não |
| `MIDIA_DISCO_PRIVADO` | `config/midia.php` | `'local'` | não |
| `MIDIA_STORAGE_LINK` | `config/midia.php` | `false` | não |
| `PORTFOLIO_MINUTOS` | `config/portfolio.php` | `30` | não |
| `PORTFOLIO_URL` | `config/portfolio.php` |  | sim |
| `SECURITY_ALERT_EMAIL` | `config/security_alerts.php` |  | não |
| `SECURITY_ALERT_SERVICE` | `config/security_alerts.php` | `'urbisdev-site'` | não |
| `SESSION_COOKIE` | `config/session.php` | `'urbisdev_session'` | não |
| `SESSION_DOMAIN` | `config/session.php` |  | não |
| `SESSION_DRIVER` | `config/session.php` | `'file'` | não |
| `SESSION_ENCRYPT` | `config/session.php` | `false` | não |
| `SESSION_EXPIRE_ON_CLOSE` | `config/session.php` | `false` | não |
| `SESSION_HTTP_ONLY` | `config/session.php` | `true` | não |
| `SESSION_LIFETIME` | `config/session.php` | `120` | não |
| `SESSION_PARTITIONED_COOKIE` | `config/session.php` | `false` | não |
| `SESSION_PATH` | `config/session.php` | `'/'` | não |
| `SESSION_SAME_SITE` | `config/session.php` | `'lax'` | não |
| `SESSION_SECURE_COOKIE` | `config/session.php` |  | não |
| `SOCRATES_LEADS` | `config/socrates.php` | `false` | sim |
| `SOCRATES_ORIGEM` | `config/socrates.php` | `'nosso'` | sim |
| `SOCRATES_TOKEN` | `config/socrates.php` |  | sim |
| `SOCRATES_URL` | `config/socrates.php` |  | sim |
| `VISITAS_CARREGAR_MIGRATIONS` | `config/visitas.php` | `true` | não |
| `VISITAS_CONEXAO` | `config/visitas.php` |  | não |
| `VISITAS_FUSO` | `config/visitas.php` | `'America/Sao_Paulo'` | não |
