# Comandos e tarefas agendadas

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

## Comandos artisan próprios

| Comando | O que faz | Classe |
|---|---|---|
| `blog:importar [--executar] [--atualizar [ATUALIZAR]] [--forcar]` | Copia os textos .md do blog para o banco (o painel passa a editá-los). | `ImportarTextosDoBlog` |
| `lgpd:expurgo [--dry-run]` | Apaga o que passou do prazo de retenção escrito em politicas_retencao. | `ExpurgarPorRetencao` |
| `socrates:entregar-outbox` | Entrega ao Sócrates os avisos pendentes na outbox | `EntregarOutboxDoSocrates` |
| `urbisdev:mcp <email>` | Sobe o servidor MCP do painel (só leitura) pelo stdio, em nome de uma conta | `McpLocal` |
| `usuarios:criar [--nome [NOME]] [--email [EMAIL]] [--perfil [PERFIL]]` | Cria uma conta de acesso ao painel. | `CriarUsuario` |

## Agenda

Quem roda é o contêiner `scheduler`. Horário em formato cron: minuto, hora, dia, mês, dia da semana.

| Quando | Fuso | O que roda | Só em |
|---|---|---|---|
| `* * * * *` | America/Sao_Paulo | `queue:work --stop-when-empty --tries=3 --max-time=50` |  |
| `* * * * *` | America/Sao_Paulo | `socrates:entregar-outbox` |  |
| `0 8 * * *` | America/Sao_Paulo | `financeiro:avisar` |  |
| `40 3 * * *` | America/Sao_Paulo | `lgpd:expurgo` |  |
