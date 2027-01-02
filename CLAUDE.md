# urbisDev Site — Contexto para IA

> **Manual:** `docs/manual/` explica como o site funciona, como continuar e como ampliar.
> `docs/manual/referencia/` é gerada do código e é grande: busque nela, não leia inteira.
> Mudou o desenho, atualize o manual no mesmo commit.

> Lido automaticamente no início de toda sessão neste repo. É curto **de
> propósito**: aqui é um site institucional, não um sistema. Se a resposta
> pra "onde isso vive?" for mais de uma frase, provavelmente você está no
> repo errado.

## O que é (e o que NÃO é)

Landing page da Urbano Dev — <https://urbisdev.tech>. Laravel 13 (PHP 8.4)
dentro de `src/`, servido por Nginx + PHP-FPM em Docker. Altcha
auto-hospedado no formulário (era Turnstile até 29/09/2026). Desde 03/11/2026
(pendência 246) tem também um **painel** em `/painel` — ver "O painel" abaixo.

**As views seguem um layout (desde 23/08/2026).** `layouts/site.blade.php`
carrega o casco — head, header, rodapé, widget de acessibilidade, pilha
social, voltar-ao-topo, rolagem suave e o script de tema — e cada página
traz só o que é dela:

```blade
@extends('layouts.site')
@section('titulo', '…')  @section('descricao', '…')
@push('estilos') <style>…</style> @endpush
@section('conteudo') … @endsection
@push('scripts') <script>…</script> @endpush
```

Antes disso cada página carregava a sua CÓPIA do casco, e a duplicação já
tinha cobrado: o widget de acessibilidade existia duas vezes, as correções
de alvo de toque de 44px tinham sido feitas só na página nova, e o rodapé
de uma tinha as redes sociais e o da outra não. **Página nova estende o
layout — não copia a irmã.**

**O site tem tema claro e escuro** (`config` nenhuma: classe `.claro` no
`<html>`, gravada em `localStorage` sob `urbis-tema`, com o seletor no
painel de acessibilidade). A marca continua nascendo escura — "cidade à
noite" é identidade, não modo. Cor literal existe em **um** arquivo:
`partials/tokens.blade.php`. Mudou token? Rode
`python3 ../socrates/docs/urbis-design/contraste.py` — e leia o CORE antes
(`../socrates/docs/urbis-design/CORE.md`).

**Topo da home = o palco da vitrine (desde 25/11/2026; movimento desde 24/11).**
O mesmo palco do urbanodev.com.br (`sistemas/urbanodev-com-br/web`): logo "UD
urbisDev" grande no centro (selo e letras animados em CSS puro, os `<span>` vêm
do Blade), o título do painel (`home.hero_titulo`, rótulo "Topo: lema") como
`<h1>` sob o logo e os dois botões, "Fale conosco" cheio e "Veja funcionando"
contorno. A etiqueta e o texto do topo antigo saíram do painel. `public/topo.js`
é a parte 1 do `vitrine.js` de lá: palavras de ação em volta e duas fileiras de
prints ao fundo, também no celular (`public/img/vitrine/`, webp 480×270; a
lista `PRINTS` no script). **O palco é escuro nos dois temas** pela classe
`.sempre-escuro`, que entra no MESMO seletor do `:root` em
`partials/tokens.blade.php` (e no dos apelidos): nenhum hex repetido. A grade de
janelas saiu do topo. Só entra print de layout **novo e aberto ao público**:
site de cliente sem trava, modelo do USI (`usi/public/img/galeria/`) ou ficha
de lançamento. Trocou um print? Mesmo nome, mesmo tamanho; o
`TopoComMovimentoTest` acusa nome sem arquivo. A lista `PALAVRAS` é a mesma da
vitrine (`web/vitrine.js`): mudou lá, muda aqui.
"Reduzir movimento" ligado = **modo calmo**, não página parada (25/11/2026):
nada se desloca, mas palavras acendem, o selo pulsa e os prints trocam
esmaecendo. O Windows com animações desligadas liga esse pedido no Chrome.

**Demonstrações (desde 11/10/2026).** `/demonstracoes` lista páginas de
exemplo com dado INVENTADO, para o visitante mexer. A lista mora em
`src/config/demonstracoes.php` (o slug do endereço só escolhe uma entrada de
lá, nunca um arquivo), cada página é uma view em `views/demonstracoes/`, e os
gráficos são SVG desenhado por `src/public/demos/graficos.js`, sem biblioteca
e sem build. Cor de gráfico é token (`--serie-1..4`), validada para daltonismo
nos dois temas; todo gráfico tem dica no mouse e tabela com os mesmos números.
Continua sem banco: o dado é gerado no navegador, com semente fixa.
Desde a segunda leva (11/10) há três que não são painel: `sites` (o visitante
troca nome, cor e logo; o logo abre por `blob:` e não sai do aparelho),
`agendamento` (a agenda parte de amanhã e nada é enviado) e `relatorio` (o PDF é
a própria página impressa, sempre com os tokens do tema claro). O ano de vendas
da oficina mora em `public/demos/dados-oficina.js`, lido pelo painel comercial e
pelo relatório: mexer ali muda os dois.

**Ficha de lançamento (desde 12/10/2026)** é a única demonstração que não é
view com script: `public/demos/lancamento/*.html` são CÓPIA ESTÁTICA das cinco
fichas da base `imobiliaria`, com o CSS e o JS do build de lá, `noindex`, e uma
faixa no topo que troca de desenho e volta ao site. Não se edita à mão: refaz-se
pela receita de `src/resources/demos-fonte/lancamento/LEIA.md` (fora de
`public/` porque tem um `seed.php`). O nginx serve esses arquivos direto, então
o `SecurityHeaders` do Laravel não passa por eles.

**Demonstração atrás de formulário (desde 11/10/2026, noite).** Entrada com
`pede_contato => true` no config só entrega a ferramenta depois do formulário
de lead com Altcha (`DemoLeadController`): o lead é um e-mail para a casa e a
liberação é uma marca na sessão (`demos_liberadas`), sem banco. A primeira é a
`planilha`: CSV e .xlsx lidos no navegador por `public/demos/planilha.js`, sem
biblioteca (o .xlsx é aberto com `DecompressionStream`) e sem requisição
nenhuma. Tudo o que vem do arquivo entra na página por `textContent`. O estilo
de formulário saiu da home para `partials/formulario-estilos.blade.php`.

**Pergunte aos dados (desde 12/10/2026)** é a única demonstração que fala com
servidor: `POST /demonstracoes/pergunte/perguntar` (`DemoIaController`) leva a
pergunta ao Sócrates por `App\Support\PergunteAosDados`, com o token de projeto
do site (`DEMO_IA_URL` e `DEMO_IA_TOKEN`; sem os dois ela some da lista e dá
404). A chave de IA, o lead e os tetos (por pessoa e por dia) moram LÁ. A tabela
que a IA lê é fixa, `resources/demos/oficina-resumo.json`, e é a mesma que a
página mostra: mudou `public/demos/dados-oficina.js`, rode
`node resources/demos-fonte/pergunte/resumir.cjs`. A resposta entra na página
por `textContent`. O formulário de contato das duas demonstrações com
`pede_contato` é um só: `partials/demo-porta.blade.php`.

**Central de chamados (desde 30/12/2026, pendência 324)** é a única que leva a um
sistema de verdade, em outro endereço (instância de demonstração do BootHelpDesk;
**sem nome de produto no site**). Ficha própria e curta em `DemoLeadController::fichaCurta`:
nome, e-mail OU WhatsApp, e o ramo (`contatos.ramo`; `email` e `telefone` aceitam nulo).
Quem passou pela ficha abre `/demonstracoes/chamados/entrar`, que emite um bilhete
assinado (`App\Support\DemonstracaoDeChamados`: 10 min, uso único, sem dado pessoal). É um
GET à parte porque a CSP `form-action 'self'` barra formulário que termina em outro
endereço. Precisa de `DEMO_CHAMADOS_URL` e `DEMO_CHAMADOS_SEGREDO` (o mesmo `DEMO_SEGREDO`
de lá); sem os dois ela some da lista e dá 404. Teste: `DemonstracaoDeChamadosTest`.

**SEO e GEO (desde 18/10/2026)** moram em `partials/seo.blade.php`, incluído
pelo layout: canônico, Open Graph e o
JSON-LD da casa (o que ela faz, contato). Contato, redes, descrição, imagem OG e os
textos da home vêm do painel desde 06/11/2026 (ver "Configuração do site" abaixo). Página nova não mexe nisso: só define
`titulo` e `descricao`, e `@section('robots', 'noindex, follow')` quando não deve
ir ao buscador. `/sitemap.xml` e `/llms.txt` saem de `App\Support\PaginasPublicas`,
que lê `config/demonstracoes.php` e o portfólio; `public/robots.txt` deixa os
robôs de IA entrarem de propósito. **Nenhum produto (Synapse, SSB) nem
cliente pelo nome** em texto da home ou nesses dados — decisão dele. **A exceção é
o USI (30/10/2026):** lançado, é citado com link para <https://usi.urbisdev.tech> no
cartão de imobiliárias, no rodapé, no `OfferCatalog` e no `llms.txt`. Logo depois do hero mora o banner de
lançamentos (Site › Lançamentos desde 06/11, ver "Lançamentos" abaixo; passagem
em `public/lancamentos.js`): só o que já foi lançado, e é o único lugar da home
que cita cliente pelo nome (Imóveis Jacob, pedido dele em 30/10/2026). A home do
USI aponta de volta para cá. As frentes
da home, o `OfferCatalog` e o `llms.txt` saem de uma lista só desde 06/11 (ver "Serviços" abaixo).
Escrever `@context` dentro de `{!! !!}` vira a diretiva do Laravel 12: monte o
JSON no `@php`. A 404 é `errors/404.blade.php`, que estende o layout.
**Acabamento de 06/11/2026 (auditoria em `Arquivos/analise/relatorios/urbisdev/AUDITORIA-SEO-GEO.md`):** tag, seção e mês do blog são `noindex, follow` pelo próprio partial e saem do sitemap (`PaginasPublicas`); o texto é `og:type=article` com a trilha pelo Blog; texto do painel sem autor assina `config('blog.autor_padrao')`; o `<title>` do layout acrescenta "— UrbisDev" quando a página não traz a marca. Diretiva Blade colada em palavra (`UrbisDev@endunless`) não é lida: derruba o layout inteiro.

**Guias (desde 31/10/2026)** são o pacote `urbanodev/blog` (`../../pacotes/blog`, público). Cada texto é um `.md` em `src/resources/blog`; o passo a passo está em `_LEIA.md` e dá para publicar texto NOVO pelo github.com, na `prod`. **Texto já importado para o banco (04/11) se revisa no painel**: o banco ganha do `.md` com o mesmo slug, e editar o arquivo não muda o site (custou três revisões em 08/11). Revisão já feita no `.md`: `blog:importar --atualizar=<slug>` (recusa se houver edição do painel, salvo `--forcar`). A configuração mora em `config/blog.php`. Sem texto publicado, o link do menu não existe.

**O painel (desde 03/11/2026, pendência 246, fechada em 26/11/2026; o estudo
`analise/em-voo/urbisdev-admin.md` foi apagado ao fechar e fica no histórico do
repo `Arquivos`).** Até aqui o site era, de
propósito, sem banco, login nem painel; ele decidiu que agora tem. O formato é
o do molde "site pequeno" (Duo/Girls/WJ), e o painel veio de lá:

- **Só o painel é Inertia + Vue** (`resources/js`, build do Vite em
  `public/build`, fora do git). O site público continua Blade, sem build, e
  **não depende do banco**: `SitePublicoSemBancoTest` derruba a conexão e pede
  as páginas. Consulta nova em layout público quebra esse teste — de propósito.
- **Postgres próprio** (`pgsql` no compose) e o `scheduler`, que roda o
  agendador e drena a fila. A senha do banco vem do `.env` da RAIZ
  (`DB_PASSWORD`); sem ela o compose não sobe.
- **Login** em `/painel/login`: senha + Altcha (o mesmo do contato,
  `App\Rules\Captcha`) + **2º fator obrigatório para toda conta**. Sem
  cadastro público: conta nasce por `php artisan usuarios:criar` ou pela tela
  Contas de acesso. Perfis `administrador` e `redacao`
  (`database/seeders/PerfisESeguranca.php`, rodado por migration). Conta
  inativa não entra. Trilha de auditoria em toda alteração de conta.
- **Cores do painel = tokens do site.** `resources/css/tokens-do-painel.css` é
  GERADO de `partials/tokens.blade.php` por
  `python3 resources/css/tokens-do-painel.py`; `TokensDoPainelTest` acusa
  divergência. Tema: a mesma chave `urbis-tema` do site.
- **CSP:** o `app.blade.php` do painel põe o nonce no script do tema, no
  `@routes` e no `@vite` (`Vite::useCspNonce` no `SecurityHeaders`).
- **`artisan` como `www-data`** (`docker compose exec -u www-data app ...`):
  rodado como root, ele cria pasta de cache com dono root e o painel dá 500.
- **Contatos (bloco 2, 04/11/2026).** `ContactController` e `DemoLeadController`
  gravam o lead em `contatos` ANTES do e-mail (`App\Support\Contatos\CaixaDeContatos`).
  Banco fora → `guardar()` devolve null e vale o caminho antigo (e-mail; log só
  se o e-mail também falhar): o POST público também não depende do banco, e o
  `SitePublicoSemBancoTest` confere. E-mail fora com o lead gravado → o
  visitante vê sucesso e o painel marca "aviso não saiu". A home leva
  `de_demo`/`de_texto` escondidos; só slug que existe é gravado. Retenção:
  `politicas_retencao` (24 meses, contato e trilha) + `lgpd:expurgo` às 03:40
  (`--dry-run` para conferir), a única exclusão real do painel.
- **Outbox ao Sócrates** (do molde): `socrates_outbox` + `OutboxDoSocrates`,
  entregue de minuto em minuto pelo `scheduler`. Precisa de `SOCRATES_URL` e
  `SOCRATES_TOKEN`; o tipo `lead.recebido` (→ `/api/site/leads`) só grava com
  `SOCRATES_LEADS=true`. **Ligado na prod desde 26/11/2026** (`~/site/src/.env`,
  dono root: escrever pelo contêiner `urbisdev-site`; backup
  `.env.antes-leads-20261126`). Lead de teste conferido ponta a ponta (card no
  kanban do Sócrates prod, sem e-mail nem telefone), depois arquivado nos dois lados.
- **Avisos ao operador (284 F3, 21/11/2026; molde da WJ).** `App\Support\Avisos\`:
  `AvisoAoOperador` grava `evento.relatado` (→ `/api/eventos`, origem `nosso`,
  `SOCRATES_ORIGEM`) e liga sozinho com URL e token, sem `SOCRATES_LEADS`. O
  Sócrates decide pela matriz (`/avisos` lá) se vira push, Telegram ou resumo.
  Ligados: `erro.500` (`AlertaDeErro`), `seguranca.conta_travada` (Lockout),
  `rajada_login` e `segundo_fator_em_serie` (`SinaisDoLogin`, contador com
  janela em cache, `SinalDeAtaque`), `robo_no_formulario` (aqui é **captcha
  recusado** no contato, na demonstração e no comentário: o site não tem
  campo-isca) e `acesso_ip_novo` (`IpsDeAcesso`, só administrador, hash HMAC do
  IP, 12 meses, o primeiro acesso é linha de base). Chave é contrato com o
  `EventoDeServico` do Sócrates. **Só camada 1**: as contas do painel são da
  casa, então não há alçada nem "o que você recebe" (molde na WJ, se um dia
  precisar). Nunca lança nem reporta: é chamado de dentro do `reportable`.
- **Leitores do blog (bloco 3b, 04/11/2026).** As views moram em
  `resources/views/blog/` e entram pelos `encaixes` do pacote (`config/blog.php`,
  v0.6): `leitores` (ajudou + comentários) no fim do texto, `mais-lidos` na
  entrada do blog e `whatsapp` em toda página do blog. A lógica e as rotas são
  daqui (`App\Blog\Leitores`, `Http\Controllers\Blog\*`); o pacote segue sem
  banco. A leitura conta por `sendBeacon` depois de 4 s com a aba à vista, uma
  vez por sessão, só agregado por dia (`blog_leituras`, sem IP); robô e
  headless ficam de fora. Comentário: nasce `pendente`, captcha e sem link no
  formulário; quem entrou pelo LinkedIn (Socialite `linkedin-openid`, só com
  `LINKEDIN_CLIENT_ID`/`SECRET`) pula o captcha e passa pela mesma fila.
  Banco fora: a contagem vira no-op, e os comentários e os mais lidos somem
  sem derrubar a página. Retenção: `comentario` (recusado/arquivado) e `voto`,
  24 meses.
- **Visitas do site (09/11/2026, pendência 263).** Pacote `urbanodev/visitas`
  (`../../pacotes/visitas`, público): o middleware `ContarVisita` está no grupo
  `web` (`bootstrap/app.php`) e conta só as rotas de `config/visitas.php` —
  as páginas do site têm nome **`site.*`** em `routes/web.php` e o blog
  `blog.*`. **Página pública nova sem `site.` no nome não é contada**; o
  `php artisan visitas:conferir` lista as que são. Sem cookie, sem IP guardado
  (marca do dia com sal que se apaga no dia seguinte), robô vira número à
  parte, logado não conta, banco fora não derruba página (grava no
  `terminate`). Tela em Visitas (`visitas.ver` = quem vê contatos ou o site) e
  cartão no Início. A contagem de leitura do blog (`blog_leituras`) segue à
  parte: ela mede quem ficou 4 s no texto, e a visita mede a página aberta.
- **Avisos do site (01/01/2027, 293).** Pacote `urbanodev/aviso-no-site` (`../../pacotes/aviso-no-site`, público; a tela
  veio da WJ). Site › Avisos (`configuracoes.gerenciar`) cria o recado; o layout lê só por `App\Support\AvisosDoSite` (banco
  fora = nenhum aviso) e a janela vem da rota do pacote, dentro da CSP. Cores pelos tokens, no layout. Exige o pacote **0.2.2+**:
  este site roda em `America/Sao_Paulo`, e até a 0.2.1 o aviso saía 3 h depois. Sem o painel:
  `php artisan aviso-no-site:gravar --listar` (simula sem `--executar`; não leva imagem).
  A leitura vale 60 s em cache e desiste em 2 s (banco lento não segura o site); gravar limpa na hora. A trilha de
  auditoria entra pelos eventos do model do pacote (`App\Models\AvisoDoSite`, ligado no `AppServiceProvider`).
- **Configuração do site (bloco 4a, 06/11/2026).** Catálogo em
  `App\Support\ConfiguracaoDoSite` (veio do Duo): chave fora dele não existe.
  Nas views, `{{ $site('contato.email') }}` (compartilhado no
  `AppServiceProvider`); o telefone escrito sai do WhatsApp (`::telefone()`),
  o título do topo aceita `*destaque*` (`::comEnfase()`, que escapa antes).
  **O `padrao` de cada chave é o texto de antes**: vale com a chave vazia e com o
  banco fora (`todas()` engole a exceção e não guarda cache). Tela em
  Site › Configurações (`configuracoes.gerenciar`, só administrador), auditada.
  Imagem OG: `App\Support\ImagemDoSite` recorta o centro em JPEG e grava em
  `storage/app/public/site/` (no backup da VPS junto com o `blog/`). Texto novo
  na home? Ponha no catálogo com o texto atual como `padrao`, não no Blade.
  Fica literal de propósito: `errors/500` (página de erro não lê banco) e o
  e-mail de aviso do `ContactController`.
- **Serviços (bloco 4b, 06/11/2026).** As frentes de "O que fazemos" são a
  tabela `servicos`, lida só por `App\Support\ServicosDoSite::lista()` (cache,
  limpo pelo próprio model ao gravar). Home, `OfferCatalog` do `partials/seo` e
  `seo/llms` leem a mesma lista: **mudar uma frente é pela tela Site › Serviços,
  não pelo Blade.** Ícone e cor são chaves de listas fechadas no mesmo arquivo
  (o banco não guarda SVG nem CSS); ícone novo = linha em `ICONES`. Banco fora →
  `PADRAO` (os 4 de 06/11, também a semente da migration); nenhum ativo → a
  seção e o catálogo somem.
- **Lançamentos (bloco 4c, 06/11/2026).** Os slides do banner são a tabela
  `lancamentos`, lida só por `App\Support\LancamentosDoSite::lista()` (mesmo
  desenho dos Serviços: cache limpo pelo model, `PADRAO` com o banco fora,
  nenhum ativo → o banner some). O `config/lancamentos.php` saiu; os 2 slides
  dele são a semente e a reserva. A imagem sobe no próprio formulário (o Vue
  manda POST com `_method=PUT` ao editar: o PHP não lê arquivo em PUT) e
  `ImagemDoSite` recorta o centro em 1200×750, JPEG, em `storage/app/public/site/`.
  A coluna `imagem` aceita os dois formatos: `site/…jpg` (disco `public`) ou
  `/lancamentos/…jpg` (as capturas de `public/`, que nunca são apagadas).
  Trocar ou remover apaga do disco só a imagem que a tela subiu.
- **Perguntas (bloco 4d, 08/11/2026).** As perguntas de "Como trabalhamos" são
  a tabela `perguntas`, lida só por `App\Support\PerguntasDoSite::lista()`
  (mesmo desenho dos Serviços: cache limpo pelo model, `PADRAO` = as 7 de
  sempre com o banco fora, nenhuma ativa → a seção some). O título conta sozinho
  (`quantasPorExtenso`). **Sem `FAQPage`**, decisão dele de 06/11. Tela em
  Site › Perguntas.
- **Financeiro (26/11/2026).** Tela Casa › Financeiro (`financeiro.gerenciar`,
  só administrador): `compromissos` (o que vence: tipo, quem paga, valor em
  **centavos**, periodicidade, `proximo_vencimento`, `avisar_dias_antes`) e
  `compromisso_pagamentos` (o histórico). **Nada se apaga** — não há rota de
  DELETE: compromisso se arquiva, pagamento se estorna (só o último válido, e
  o vencimento volta). Pagar empurra o vencimento pela `Periodicidade`
  (`NoOverflow`: 31/01 → 28/02 → 28/03); "uma vez só" vai para arquivado. A
  situação (em dia, vence em N, atrasado) é calculada, nunca gravada. O aviso é
  `financeiro:avisar` às 08:00 (`--dry-run` para conferir à mão): uma vez por
  vencimento ao entrar na janela (`financeiro.vencimento_proximo`, normal) e,
  atrasado, no 1º dia e a cada 7 (`financeiro.vencimento_atrasado`, urgente).
  As duas chaves estão no catálogo do Sócrates (`c41647d`). As travas
  `aviso_*` se gravam por consulta, fora da trilha.
  **Desde 26/11 (noite) a regra mora no pacote `urbanodev/financeiro`**
  (`config/financeiro.php`; README em `vendor/urbanodev/financeiro`). Os models
  do app só estendem os do pacote para pôr o `Auditable`; o comando é o do
  pacote, e o `App\Support\Financeiro\AvisadorDoSite` liga o aviso à outbox.
  `carregar_migrations` = false (as tabelas são daqui, com as mesmas colunas).
  **PIX:** compromisso a receber com valor mostra QR + copia e cola
  (`FINANCEIRO_PIX_CHAVE/_NOME/_CIDADE`; conta = telefone dele, decidido em
  26/11). Estático: não avisa que caiu, registra-se o pagamento à mão. Sem as
  três variáveis, a tela não mostra PIX. ⚠️ Em prod as variáveis ainda não
  estão no `.env` (que é root: `docker exec -u 0 urbisdev-site`).
- **Idioma:** `lang/pt_BR` (desde 08/11/2026, veio do molde). Campo novo com
  nome de coluna feio? Ponha a linha em `attributes` de `lang/pt_BR/validation.php`.
- Por blocos (6.4 do estudo): 1 Fundação ✅ · 2 Contatos ✅ (lado do Sócrates
  pendente) · 3 Blog no banco ✅ (3a editor, 3b leitores) · 4 Configurações, serviços, lançamentos e perguntas (4a–4d ✅) ·
  5 Produção ✅ (05/11/2026; o bloco 4 vem depois, direto em produção).
  **O painel está em produção** (`urbisdev.tech/painel`). O urbisdev **só tem
  produção** (decisão dele, 05/11): texto novo se confere pela **Prévia** do
  painel, nunca num ambiente à parte. O `urbisdev-site-dev` **foi desligado em
  06/11/2026** (backup em `~/backups/urbisdev-site-dev-desligado-20261106/` na
  VPS; para religar, `infra/README.md`). Publicar = push na **`prod`** (desde
  06/11/2026; a `pre-prod` só junta — runbook 20 do Sócrates, topo). A receita
  (`site_prod` no `publicar.sh`) constrói a imagem do commit novo **antes** do
  `git pull`, então a troca leva menos de 1 minuto.

**Suíte de testes (desde 03/11/2026).** `docker compose exec app php artisan test`,
contra o banco `urbisdev_testing` do mesmo Postgres (crie uma vez:
`docker compose exec pgsql psql -U urbisdev -c 'CREATE DATABASE urbisdev_testing;'`).
O `phpunit.xml` força as variáveis com `force="true"` e repete como `<server>`:
sem isso o ambiente do contêiner (`DB_DATABASE=urbisdev`) vence e a suíte apaga
o banco do site.

Este é o único repo do ecossistema que **não** é satélite do Sócrates —
não manda presença, não aparece no kanban. (Desde 12/10/2026 tem um token de
projeto, usado só pela demonstração de IA.)

**Mas desde 12/10/2026 ele LÊ o portfólio de lá** (pendência 203, decisão do
Ricardo). A seção "Trabalhos" da home, a página `/trabalhos` e o link do menu
saem de `GET <Sócrates>/api/portfolio`, endereço público e sem token: é no
Sócrates, na guia Portfólio de cada projeto, que se marca o que aparece, em que
categoria e se o nome do cliente pode sair. Aqui mora só `App\Support\Portfolio`:
lê com teto de 4 s, guarda no cache de arquivo (uma cópia que vence em 30 min e
outra que não vence) e copia as capturas para `storage/app/private/portfolio`.
Com o Sócrates fora, o site mostra a última cópia; sem cópia nenhuma, ou sem
`PORTFOLIO_URL` no `.env`, a seção, a página e o link simplesmente não existem.
Continua sem banco. Texto de trabalho não se edita aqui: edita-se lá.
**Vídeos (desde 19/12/2026)** vêm na mesma resposta, em `videos`: só o id do
YouTube, conferido por regex (`Portfolio::ID_DO_YOUTUBE`), e a capa pelo mesmo
`copiarCaptura`. O cartão (`partials/video-cartao`) é um link para o YouTube
que o script (com nonce, `@pushOnce`) troca pelo iframe `youtube-nocookie` no
clique: nada do YouTube carrega antes disso. Home = só os de `destaque`. Cópia
antiga do cache, sem `videos`, conta como nenhum.

**A CSP barra (desde 31/10/2026, pendência 136; medida em report-only desde
18/10).** O `SecurityHeaders` manda `Content-Security-Policy` com um nonce
novo por requisição. **Todo `<script>` embutido leva
`nonce="{{ $cspNonce ?? '' }}"`**, senão não roda, e **nada de `onclick=`** nem
de outro atributo de evento, porque o nonce não vale para eles: use
`addEventListener`. Script com `src=` próprio não precisa do nonce. O
navegador continua relatando ao `POST /csp-relato` (`CspRelatoController`), e a
lista fica em `storage/logs/csp-*.log`, uma linha por violação distinta, com
teto diário. `use.typekit.net` e `font-src data` que aparecem lá vêm de
extensão do visitante, não do site. O `limit_req` do site
mora no nginx do HOST (cópia em `infra/nginx-host-urbisdev.conf`): é o único
andar que vê o IP de quem visita. O Laravel confia no `X-Forwarded-For` e no
`X-Forwarded-Proto` que ele manda (`trustProxies` em `bootstrap/app.php`, só
esses dois); até 18/10 via todo mundo como o gateway do Docker, e cada
`throttle` era um balde só para a internet inteira.

## Rodar

```bash
echo 'DB_PASSWORD=urbisdev_local' > .env      # uma vez: senha do Postgres local
docker compose up -d --build                  # http://localhost:8109
docker compose exec -u www-data app php artisan migrate
(cd src && npm ci && npm run build)           # só o painel precisa do build
```

Mailpit local em <http://localhost:8027> (é **do repo**, não a Mailpit
compartilhada da 8040 — este projeto não usa a infra `urbanodev`).

## Deploy (reescrito em 20/12/2026)

**Push na `prod` publica.** O vigia da VPS testa, constrói a imagem com o site no ar e troca
em menos de um minuto (`~/publicar.sh urbisdev prod` à mão; runbook 20 do Sócrates). A
`pre-prod` só junta. O `.github/workflows/deploy.yml` ficou como reserva: roda apenas por
acionamento manual.

Branch de trabalho sai da `prod`. Medido em 20/12/2026: `prod`, `pre-prod` e
`feat/videos-no-portfolio` no mesmo commit; a `main` **136 commits atrás**, sem uso. Não
conclua "site desatualizado" pela `main`: compare com `origin/prod`, ou peça a página.

### Armadilhas do envio por rsync (incidente de 31/07/2026)

Valem para o `deploy.yml`, se um dia ele for religado.

1. **`--delete` do rsync apaga o que só existe no servidor.** Foi assim
   que o deploy derrubou o site: levou junto o `.env` da raiz, o
   `src/.env.production` e os `certbot/conf/*.pem`. O input `EXCLUDE` hoje
   protege `.env*`, `storage`, `certbot` e `src/bootstrap/cache` —
   **nunca remova uma dessas entradas** sem entender o que só existe lá.
2. **`--exclude` dentro de `ARGS` não funciona** no `ssh-deploy@v5`: as
   aspas viram argumento posicional e ele morre com `Unexpected remote
   arg` antes mesmo de conectar. Exclusão vai no input `EXCLUDE`, não em
   `ARGS`.
3. **`src/bootstrap/cache` volta com dono errado a cada deploy.** O `-a`
   do rsync reaplica as permissões do checkout (`urbisdev:755`), o
   www-data perde escrita e o site responde 500. Por isso a pasta está no
   `EXCLUDE`.
4. **`docker-compose.override.yml` é de desenvolvimento e não pode subir.**
   Ele já vazou pra VPS e deixou a produção rodando `APP_ENV=local` +
   `APP_DEBUG=true` por quase um mês, com o Mailpit de dev junto. Está no
   `EXCLUDE` — mantenha lá.
5. **Quem termina TLS é o nginx do HOST, não o container.** Os certs reais
   vivem em `/etc/letsencrypt` do host; o `certbot/` do repo é cópia
   montada pelo container. Foi por isso que o HTTPS não caiu durante o
   incidente — não conclua daí que o `certbot/` do repo é descartável.

## Fluxo de trabalho — AFTSCD

Mesmo fluxo dos outros repos (**A**nalise → **F**aça → **T**este →
**S**egurança → **C**ommit → **D**ocumente → **+**), com duas ressalvas
honestas pro tamanho daqui:

- **T** = a suíte (`php artisan test`, ver "Suíte de testes") **e** o smoke
  real: subir o contêiner e conferir a página (Playwright ou `curl`); no
  painel, login de verdade até uma tela autenticada.
- Há `CHANGELOG.md` e, em `docs/`, só o manual. O `.githooks/commit-msg` está
  ativo e, por não achar `docs/SESSAO_ATUAL.md`, só **avisa** sobre o
  checkpoint em vez de bloquear. O checkpoint continua valendo: ele é um
  commit no **Sócrates** (`../socrates/docs/SESSAO_ATUAL.md`), que é o
  "onde paramos" do ecossistema inteiro.

Repo clonado do zero precisa de `git config core.hooksPath .githooks`.

## Servidores MCP

Este repo não tem `.mcp.json`. É consciente: `laravel-boost` precisaria do
container de pé (aqui o fluxo normal é subir só pra checar o site), e
`playwright`/`context7` fazem pouca diferença numa página só. Se um dia a
sessão precisar de navegação semântica pesada, o padrão dos 5 repos
Laravel está em `../socrates/docs/PADROES.md` § "Servidores MCP".

### O MCP do painel (desde 18/12/2026) — o site SERVE um MCP

Diferente do de cima (MCP que a sessão usa para programar): este é o próprio
site expondo o painel para o Claude do Ricardo, **só leitura**. Molde: o do
Sócrates (`../socrates/docs/decisoes/0007-mcp-pela-aplicacao.md`).

- **Só local, pelo ssh** (decisão dele, seletor de 18/12): `routes/ai.php` tem
  `Mcp::local` e **nenhum `Mcp::web`** — não há endpoint na internet. Quem tem
  a chave da VPS já tem o banco; o e-mail só diz em nome de quem as permissões
  valem. Conta inexistente ou desativada: o comando não sobe.
- **Por que aqui e não pelo Sócrates** (o ADR 0007 manda satélite ser lido
  pelo Sócrates): o urbisdev não é satélite e o Sócrates não tem estes dados;
  repassar exigiria API nova aqui + token entre os dois, mais superfície que
  um comando local.
- **Ferramentas** (`app/Mcp/Tools`, base `FerramentaDoPainel`): cada uma exige a
  permissão da tela equivalente e quem não a tem nem a vê.
  `contatos-listar` e `contato-detalhe` (`leads.ver`; e-mail e telefone só com
  `com_contatos`), `visitas` (`visitas.ver`), `site-conteudo` (serviços, banner,
  perguntas com o oculto marcado + trabalhos do Sócrates; `configuracoes.gerenciar`),
  `blog-textos` e `blog-comentarios` (`blog.gerenciar`). Financeiro, contas e
  auditoria ficaram fora de propósito.
- **Rastro:** cada chamada vai para o log (`mcp.ferramenta`: quem, qual,
  argumentos). A tabela `auditorias` é de alteração, não de leitura.
- **Escrita** entra ação por ação, por decisão dele, cada uma com teste.
- **Ligar no Claude Code** (`~/.claude.json`, não se commita), entrada `urbisdev-prod`:
  `ssh -o BatchMode=yes urbisdev-vps docker exec -i -u www-data urbisdev-site php artisan urbisdev:mcp <e-mail>`.
  O `-u www-data` é obrigatório (root cria cache com dono root e o painel dá 500).
- **Sem IA:** o painel em `/painel` é o caminho completo; nada aqui mostra o
  que a tela não mostra. Teste: `tests/Feature/McpDoPainelTest.php`.

## Referências

- `docs/manual/README.md` — por onde começar; `README.md` — stack e pastas.
- `../socrates/docs/SESSAO_ATUAL.md` — "onde paramos" do ecossistema; o
  incidente do CD está no checkpoint 18 (31/07/2026), com a cadeia de
  causas run a run.
- `../socrates/docs/PADROES.md` — o que é padrão comum aos sistemas. A
  pilha social flutuante e o scroll suave desta landing seguem o padrão da
  Welcome do SSB descrito lá.
