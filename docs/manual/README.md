# Manual do site urbisdev.tech

Para quem vai entender, consertar ou ampliar este site sem ninguém explicando.
Escrito em 20/12/2026, conferido no código.

**O que é.** O site da Urbano Dev (<https://urbisdev.tech>) e o painel que o alimenta, em
`/painel`. Tem a página inicial, trabalhos, demonstrações para o visitante mexer, blog,
formulário de contato, contagem de visitas e um controle de contas a pagar da casa.

| Quem usa | O que alcança |
|---|---|
| Visitante | O site, sem cadastro |
| Redação | Textos do blog e caixa de contatos |
| Administrador | Tudo: conteúdo, contas, financeiro, auditoria |

## O que ler, e quando

| Preciso de... | Leia |
|---|---|
| Entender como as peças se juntam | [01-como-funciona.md](01-como-funciona.md) |
| Mudar, acrescentar ou publicar | [02-continuar-e-ampliar.md](02-continuar-e-ampliar.md) |
| Achar classe, tabela, rota, tela ou comando | [referencia/](referencia/README.md) (gerada do código) |
| O que está pronto e o que falta | `sistemas/socrates/docs/passagem/produtos/sites-e-parceiros.md`, seção 1 |
| A história e o porquê de cada parte | [`../../CLAUDE.md`](../../CLAUDE.md) |
| Configuração do servidor | [`../../infra/README.md`](../../infra/README.md) |

## Pôr para rodar

O Laravel fica em `src/`; os contêineres, na raiz. Este repositório **não** usa a infra
compartilhada: tem Postgres e Mailpit próprios.

```bash
echo 'DB_PASSWORD=urbisdev_local' > .env        # uma vez
docker compose up -d --build                    # http://localhost:8109
docker compose exec -u www-data app php artisan migrate
(cd src && npm ci && npm run build)             # só o painel precisa
docker compose exec -u www-data app php artisan usuarios:criar
```

E-mails locais: <http://localhost:8027>. Testes, com banco próprio criado uma vez:

```bash
docker compose exec pgsql psql -U urbisdev -c 'CREATE DATABASE urbisdev_testing;'
docker compose exec -u www-data app php artisan test
```

## Manter este manual

O texto muda quando o desenho muda, no mesmo commit. A referência se refaz sozinha:
`python3 docs/manual/gerar-referencia.py` (`--conferir` só diz se está velha).
