# Continuar e ampliar

## Antes de qualquer mudança

1. Testes verdes (comandos no [README](README.md)).
2. Não existe ambiente de teste na internet: o que vai para `prod` é o que o visitante vê.
   Confira no local, nos temas claro e escuro, no celular, com "reduzir movimento" ligado.
3. Não cite cliente nem produto pelo nome em texto da página inicial, fora as exceções
   anotadas no `CLAUDE.md`.

## O módulo-modelo: Perguntas

O menor conteúdo editável completo. Copie-o (caminhos dentro de `src/`):

| Peça | Arquivo |
|---|---|
| Model | `app/Models/Pergunta.php` |
| Leitura com cache e reserva | `app/Support/PerguntasDoSite.php` |
| Controller | `app/Http/Controllers/Painel/PerguntaController.php` |
| Rotas | `routes/web.php`, `painel.perguntas.*` |
| Tela | `resources/js/Pages/Painel/Perguntas/Index.vue` |
| Teste | `tests/Feature/PerguntasDoSiteTest.php` |

## Receitas

### Uma página pública nova

1. Rota com nome `site.alguma-coisa` (sem isso, não conta visita).
2. View que estende `layouts.site`, com `titulo` e `descricao`.
3. Entrada em `PaginasPublicas`, que alimenta o mapa do site e o `llms.txt`.
4. Nada de banco direto na view.

### Um texto novo na página inicial

Chave em `ConfiguracaoDoSite`, com o texto atual como `padrao`. Não escreva no Blade.

### Trocar um trabalho ou vídeo

Não é aqui. No Sócrates, abra o projeto e a guia Portfólio. Espere até 30 minutos.

### Uma demonstração nova

Entrada em `config/demonstracoes.php` e view em `views/demonstracoes/`. Dado inventado, sem
servidor. Para pedir contato antes, `pede_contato => true`.

### Ligar, desligar ou conferir a "Central de chamados"

Ela leva a um sistema que roda em outro endereço. No `src/.env`:

```
DEMO_CHAMADOS_URL=https://endereco-da-demonstracao
DEMO_CHAMADOS_SEGREDO=<o mesmo DEMO_SEGREDO de lá>
```

Depois, `php artisan config:cache` se a configuração estiver em cache. Para desligar, esvazie
a URL: a página some da lista e responde 404.

- "Link vencido" logo ao entrar: os dois segredos estão diferentes, ou o relógio de uma das
  máquinas está errado (o bilhete vale 10 minutos).
- Ramo novo na ficha: `RAMOS` em `app/Support/DemonstracaoDeChamados.php`.
- Telas novas: capturas 1280×680 reduzidas para 960×510, em `public/demos/chamados/`, nos dois temas.

### Uma permissão ou perfil

`database/seeders/PerfisESeguranca.php` e `app/Support/Perfis.php`.
`PermissoesPorRotaTest` confere que cada rota do painel exige a sua.

### Trocar uma cor

`partials/tokens.blade.php`, depois `python3 resources/css/tokens-do-painel.py`, para o
painel acompanhar. `TokensDoPainelTest` acusa se esquecer.

## Caminhos de ampliação

| Ideia | O que já existe | O que falta |
|---|---|---|
| Mais textos no blog | Editor, prévia, comentários | Escrever. É o que mais traz visita |
| Página por tipo de cliente | Layout, busca, demonstrações | Conteúdo de cada uma |
| Cópia em inglês | Textos centralizados no painel | Campo por idioma e rotas |
| Propostas a partir do contato | O contato já vira cartão no Sócrates | Botão lá que abra a proposta preenchida |
| Cobrança com baixa automática | Pix com valor e código | Gateway e aviso de pagamento |

## Publicar

```bash
git push origin <sua-branch>                # guarda o trabalho
git push origin <sua-branch>:pre-prod       # junta
git push origin pre-prod:prod               # publica em urbisdev.tech
```

O servidor testa, constrói e troca em menos de um minuto. Guia:
`sistemas/socrates/docs/20-runbook-deploy.md`. A `main` está muito atrás: **não saia dela**,
saia da `prod`.

No servidor, rode `artisan` sempre com `-u www-data`. Como root ele cria pasta de cache com
dono errado e o painel responde 500.

## Quando algo der errado

| Sintoma | Olhe |
|---|---|
| Painel 500, site normal | Dono das pastas em `storage`, ou banco fora |
| Script da página não roda | Falta o `nonce`; veja `storage/logs/csp-*.log` |
| Trabalhos sumiram | `PORTFOLIO_URL`, ou Sócrates fora sem cópia guardada |
| Mudei o texto no `.md` e nada | Texto já importado se edita no painel |
| Contato não chegou | Painel, Contatos: se estiver lá com "aviso não saiu", é o e-mail |
| Pix não aparece | Faltam as variáveis `FINANCEIRO_PIX_*` |
| Teste apagou o banco | Rodou sem o `phpunit.xml` do projeto |
