# Classes: Http/Controllers

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

36 classes. Índice geral em [README.md](README.md).

Pastas: [app/Http/Controllers](#apphttpcontrollers) · [app/Http/Controllers/Auth](#apphttpcontrollersauth) · [app/Http/Controllers/Auth/TwoFactor](#apphttpcontrollersauthtwofactor) · [app/Http/Controllers/Blog](#apphttpcontrollersblog) · [app/Http/Controllers/Painel](#apphttpcontrollerspainel)

## app/Http/Controllers

### ContactController

`ContactController.php:13`

- Rotas: `POST /contato` → `store()`

### Controller

`Controller.php:5` · classe abstrata

- Usada por: `AparelhosConfiaveisController`, `AuditoriaController`, `AuthenticatedSessionController`, `AvisoDoSiteController`, `BlogPreviaController`, `ComentarioController` e mais 29

### CspRelatoController

`CspRelatoController.php:24`

Recebe o relato de violação da CSP em modo report-only (pendência 136, 18/10/2026).

- Rotas: `POST /csp-relato`

### DemoDadosController

`DemoDadosController.php:13`

As três consultas de dado público das demonstrações (Galeria de sites e Agendamento). GET, sem sessão a guardar, e com `throttle` próprio na rota: cada uma pode virar chamada a uma API de fora.

- Rotas: `GET /demonstracoes/dados/cep/{cep}` → `cep()`, `GET /demonstracoes/dados/cnpj/{cnpj}` → `cnpj()`, `GET /demonstracoes/dados/feriados` → `feriados()`

### DemoIaController

`DemoIaController.php:14`

A pergunta da demonstração "Pergunte aos dados". Só responde a quem passou pelo formulário de lead nesta sessão (`DemoLeadController`), e a resposta é sempre JSON com um `texto` para a página mostrar como texto puro.

- Rotas: `POST /demonstracoes/pergunte/perguntar` → `perguntar()`

### DemoLeadController

`DemoLeadController.php:32`

O formulário na frente de uma demonstração com `pede_contato` (decisão do Ricardo, 11/10/2026): nome, e-mail e telefone, com o nosso captcha. Vira lead na caixa da casa e libera a ferramenta para ESTA sessão.

- Rotas: `POST /demonstracoes/{slug}/liberar` → `store()`, `GET /demonstracoes/chamados/entrar` → `entrarNosChamados()`
- `entrarNosChamados()`: Abre a central de chamados com um bilhete novo. É um GET à parte, e não o redirect do formulário, porque a CSP (`form-action 'self'`) barra o formulário que termina em outro endereço.

### ProfileController

`ProfileController.php:20`

- Rotas: `GET /painel/perfil` → `edit()`, `PATCH /painel/perfil` → `update()`
- `edit()`: Display the user's profile form.
- `update()`: Update the user's profile information.

## app/Http/Controllers/Auth

### AuthenticatedSessionController

`AuthenticatedSessionController.php:14`

- Rotas: `GET /painel/login` → `create()`, `POST /painel/login` → `store()`, `POST /painel/logout` → `destroy()`
- `create()`: Display the login view.
- `store()`: Handle an incoming authentication request.
- `destroy()`: Destroy an authenticated session.

### ConfirmablePasswordController

`ConfirmablePasswordController.php:13`

- Rotas: `GET /painel/confirm-password` → `show()`, `POST /painel/confirm-password` → `store()`
- `show()`: Show the confirm password view.
- `store()`: Confirm the user's password.

### NewPasswordController

`NewPasswordController.php:17`

- Rotas: `GET /painel/reset-password/{token}` → `create()`, `POST /painel/reset-password` → `store()`
- `create()`: Display the password reset view.
- `store()`: Handle an incoming new password request.

### PasswordController

`PasswordController.php:11`

- Rotas: `PUT /painel/password` → `update()`
- `update()`: Update the user's password.

### PasswordResetLinkController

`PasswordResetLinkController.php:13`

- Rotas: `GET /painel/forgot-password` → `create()`, `POST /painel/forgot-password` → `store()`
- `create()`: Display the password reset link request view.
- `store()`: Handle an incoming password reset link request.

## app/Http/Controllers/Auth/TwoFactor

### AparelhosConfiaveisController

`AparelhosConfiaveisController.php:15`

Remover aparelho confiável, em Minha conta. "Confiar" sem porta de saída é porta que não fecha: a remoção nasce na mesma rodada da confiança.

- Rotas: `DELETE /painel/two-factor/aparelhos/{aparelho}` → `destroy()`, `DELETE /painel/two-factor/aparelhos` → `destroyAll()`

### ConfirmTwoFactorController

`ConfirmTwoFactorController.php:19`

Fase 2 da ativação: valida um código gerado pelo aplicativo e só então liga o segundo fator, devolvendo os códigos de recuperação UMA única vez. No banco eles ficam hasheados, então não há como reexibir depois — mesma escolha do Sócrates e do USI.

- Rotas: `POST /painel/two-factor/confirm`

### DisableTwoFactorController

`DisableTwoFactorController.php:14`

Desligar o segundo fator rebaixa a segurança da conta, então exige a senha atual — senão uma sessão sequestrada desliga a proteção sem atrito nenhum. Serve também para desistir de uma ativação que ficou pela metade.

- Rotas: `DELETE /painel/two-factor/disable`

### EnableTwoFactorController

`EnableTwoFactorController.php:16`

Fase 1 da ativação: gera e guarda o segredo, mas NÃO liga o segundo fator (`dois_fatores_confirmado_em` continua nulo). Só o ConfirmTwoFactorController, depois de validar um código de verdade, ativa — assim ninguém se tranca fora da conta com um QR code que o aplicativo nunca leu.

- Rotas: `POST /painel/two-factor/enable`

### ShowTwoFactorChallengeController

`ShowTwoFactorChallengeController.php:17`

Tela do segundo fator. Auto-protegida: sem a marca de sessão deixada pelo LoginRequest (senha já conferida), não há desafio nenhum a mostrar — volta para o login em vez de expor a tela.

- Rotas: `GET /painel/two-factor-challenge`

### StoreTwoFactorChallengeController

`StoreTwoFactorChallengeController.php:23`

Fecha o login: confere o segundo fator e só então autentica de verdade. O mesmo campo aceita o código de 6 dígitos do aplicativo OU um código de recuperação (uso único) — é o que a pessoa tem em mãos quando perdeu o celular, e uma tela separada só atrapalharia nesse momento.

- Rotas: `POST /painel/two-factor-challenge`
- Testes: `TwoFactorTest`

## app/Http/Controllers/Blog

### LeitoresController

`LeitoresController.php:31`

O que o leitor faz no fim de um texto do blog (bloco 3b da 246, 04/11/2026): conta a leitura, responde "Este texto ajudou?" e comenta.

- Rotas: `POST /blog/{slug}/lido` → `lido()`, `POST /blog/{slug}/ajudou` → `ajudou()`, `POST /blog/{slug}/comentarios` → `comentar()`

### LinkedinController

`LinkedinController.php:24`

"Comentar com o LinkedIn" (bloco 3b da 246, 04/11/2026). Não é login no site: o LinkedIn só confirma nome e e-mail, que ficam na sessão para o formulário de comentário. Sem as chaves no `.env`, tudo aqui dá 404 e o botão nem aparece. A foto que o LinkedIn devolve é ignorada: mostrar a imagem do servidor deles avisaria o LinkedIn de cada visita.

- Rotas: `GET /blog/entrar/linkedin` → `entrar()`, `GET /blog/entrar/linkedin/retorno` → `retorno()`, `POST /blog/entrar/linkedin/sair` → `sair()`
- Métodos: `disponivel()`

## app/Http/Controllers/Painel

### AuditoriaController

`AuditoriaController.php:21`

A trilha de alterações, só de leitura. Não há ação nenhuma nesta tela, e isso é a definição da coisa: trilha que a aplicação sabe editar não serve de trilha. O único caminho de saída daqui é o expurgo por retenção (`lgpd:expurgo`).

- Rotas: `GET /painel/auditoria`

### AvisoDoSiteController

`AvisoDoSiteController.php:29`

Site › Avisos (293, ADR 0008 do Sócrates; aqui desde 01/01/2027). O recado que abre numa janela para quem visita o site (datas, recesso). Veio da WJ. Toda gravação passa pelo `GravarAviso` do pacote `urbanodev/aviso-no-site`, o mesmo do comando `aviso-no-site:gravar`. Site de um dono só: escopo nulo. Quem lê para o site é `App\Support\AvisosDoSite`.

- Rotas: `GET /painel/site/avisos` → `index()`, `POST /painel/site/avisos` → `store()`, `POST /painel/site/avisos/{aviso}` → `update()`, `PATCH /painel/site/avisos/{aviso}/alternar` → `alternar()`, `DELETE /painel/site/avisos/{aviso}` → `destroy()`, `POST /painel/site/avisos/{aviso}/restaurar` → `restore()`
- `alternar()`: Liga ou desliga sem abrir o formulário (não muda a versão). O botão diz o estado que quer: inverter o do banco religaria o aviso numa aba antiga.

### BlogPreviaController

`BlogPreviaController.php:21`

Prévia de texto agendado (04/11/2026, pedido do Ricardo ao levar o painel à produção antes do bloco 3). O site público só mostra o que já chegou na data; aqui quem tem `blog.gerenciar` lê o texto futuro com a cara do site.

- Rotas: `GET /painel/blog/previa/{slug}`, `GET /painel/blog/textos/{texto}/previa` → `doBanco()`
- `doBanco()`: Texto do banco, em qualquer situação (bloco 3a): o rascunho também precisa ser visto com a cara do site antes de ir ao ar. Arquivado, não.

### ComentarioController

`ComentarioController.php:25`

Moderação dos comentários do blog (04/11/2026, bloco 3b da 246). Sem filtro, a tela é a FILA: os que aguardam, do mais antigo ao mais novo. Aprovar põe no ar; recusar tira (e o recusado expira pela retenção); responder publica a resposta da equipe como "urbisDev" embaixo do comentário. Ninguém apaga daqui: arquivar esconde.

- Rotas: `GET /painel/blog/comentarios` → `index()`, `PUT /painel/blog/comentarios/{comentario}` → `update()`, `DELETE /painel/blog/comentarios/{comentario}` → `destroy()`, `PATCH /painel/blog/comentarios/{comentario}/restaurar` → `restaurar()`

### ConfiguracaoController

`ConfiguracaoController.php:23`

A configuração do site (bloco 4a da 246, 06/11/2026; veio do Duo). A tela inteira se desenha do catálogo (`ConfiguracaoDoSite::paraTela()`) e a validação sai do mesmo array (`::regras()`): chave nova aparece na tela e ganha validação sem ninguém tocar neste arquivo.

- Rotas: `GET /painel/site/configuracoes` → `edit()`, `PUT /painel/site/configuracoes` → `update()`, `POST /painel/site/configuracoes/imagem/{chave}` → `imagem()`
- `imagem()`: Troca (ou tira, com `remover`) a imagem de uma chave do tipo `imagem`. A imagem já subiu pelo pacote (perfil `capa`, 1200×630 JPEG): aqui chega só o `uuid` escolhido na galeria (255, 07/11/2026).

### ContatoController

`ContatoController.php:27`

Contatos do site (04/11/2026, bloco 2 da 246): quem escreveu pelo formulário ou abriu uma demonstração.

- Rotas: `GET /painel/contatos` → `index()`, `GET /painel/contatos/{contato}` → `show()`, `PUT /painel/contatos/{contato}` → `update()`, `DELETE /painel/contatos/{contato}` → `destroy()`, `PATCH /painel/contatos/{contato}/restaurar` → `restaurar()`, `GET /painel/contatos/{contato}/exportar` → `exportar()`
- `exportar()`: LGPD art. 18, II: o titular pediu os dados dele. Sai tudo o que o site guarda com aquele e-mail, inclusive o arquivado, num JSON para mandar.

### FinanceiroController

`FinanceiroController.php:33`

Financeiro (26/11/2026): o que vence, quanto, de quanto em quanto tempo, e o histórico de cada pagamento. A regra mora no pacote `urbanodev/financeiro` (desde 26/11, noite); aqui ficam a tela, a validação e o PIX da mensalidade.

- Rotas: `GET /painel/financeiro` → `index()`, `POST /painel/financeiro` → `store()`, `PUT /painel/financeiro/{compromisso}` → `update()`, `POST /painel/financeiro/{compromisso}/arquivar` → `arquivar()`, `POST /painel/financeiro/{compromisso}/reativar` → `reativar()`, `POST /painel/financeiro/{compromisso}/pagamentos` → `pagar()`, `POST /painel/financeiro/{compromisso}/pagamentos/{pagamento}/estornar` → `estornar()`

### ImagensController

`ImagensController.php:23`

A galeria do painel (255, 07/11/2026): as imagens do pacote urbanodev/midia e, quando a tela não pede um perfil só, as ilustrações dos guias em `public/img/guias` (decisão dele: a galeria do editor continua oferecendo).

- Rotas: `GET /painel/imagens` → `index()`

### LancamentoController

`LancamentoController.php:30`

Site › Lançamentos: os slides do banner logo depois do hero (bloco 4c da 246, 06/11/2026). Mesmo desenho de Site › Serviços: um formulário para adicionar e editar, Ocultar/Mostrar, Subir/Descer e remover.

- Rotas: `GET /painel/site/lancamentos` → `index()`, `POST /painel/site/lancamentos` → `store()`, `PUT /painel/site/lancamentos/{lancamento}` → `update()`, `DELETE /painel/site/lancamentos/{lancamento}` → `destroy()`, `POST /painel/site/lancamentos/{lancamento}/mover` → `mover()`
- `mover()`: Troca de lugar com o vizinho de cima (`subir`) ou de baixo (`descer`).

### LeitoresDoBlogController

`LeitoresDoBlogController.php:22`

O que os leitores fazem com cada texto (04/11/2026, bloco 3b da 246): leituras (contagem nossa, sem script de terceiro), "ajudou?", comentários e contatos que chegaram vindo do texto. Uma linha por texto publicado.

- Rotas: `GET /painel/blog/leitores`

### PainelController

`PainelController.php:26`

Início do painel (03/11/2026, bloco 1 da pendência 246). Nasce pequeno de propósito: o que já existe para mostrar é o blog (lido dos `.md`, como o site lê) e o que mudou no painel. Desde o bloco 2 (04/11/2026), os contatos que esperam resposta.

- Rotas: `GET /painel` → `index()`

### PerguntaController

`PerguntaController.php:23`

Site › Perguntas: as de "Como trabalhamos" (bloco 4d da 246, 08/11/2026).

- Rotas: `GET /painel/site/perguntas` → `index()`, `POST /painel/site/perguntas` → `store()`, `PUT /painel/site/perguntas/{pergunta}` → `update()`, `DELETE /painel/site/perguntas/{pergunta}` → `destroy()`, `POST /painel/site/perguntas/{pergunta}/mover` → `mover()`
- `mover()`: Troca de lugar com a vizinha de cima (`subir`) ou de baixo (`descer`).

### ServicoController

`ServicoController.php:24`

Site › Serviços: as frentes de "O que fazemos" (bloco 4b da 246, 06/11/2026).

- Rotas: `GET /painel/site/servicos` → `index()`, `POST /painel/site/servicos` → `store()`, `PUT /painel/site/servicos/{servico}` → `update()`, `DELETE /painel/site/servicos/{servico}` → `destroy()`, `POST /painel/site/servicos/{servico}/mover` → `mover()`
- `mover()`: Troca de lugar com o vizinho de cima (`subir`) ou de baixo (`descer`).

### TextoController

`TextoController.php:31`

Blog no painel (bloco 3a da 246, 04/11/2026): escrever, agendar, arquivar.

- Rotas: `GET /painel/blog/textos` → `index()`, `GET /painel/blog/textos/novo` → `create()`, `POST /painel/blog/textos` → `store()`, `GET /painel/blog/textos/{texto}` → `edit()`, `PUT /painel/blog/textos/{texto}` → `update()`, `DELETE /painel/blog/textos/{texto}` → `destroy()`, `PATCH /painel/blog/textos/{texto}/restaurar` → `restaurar()`

### UsuarioController

`UsuarioController.php:23`

- Rotas: `GET /painel/usuarios` → `index()`, `GET /painel/usuarios/criar/novo` → `create()`, `POST /painel/usuarios` → `store()`, `GET /painel/usuarios/{usuario}/editar` → `edit()`, `PUT /painel/usuarios/{usuario}` → `update()`, `DELETE /painel/usuarios/{usuario}` → `destroy()`, `PATCH /painel/usuarios/{usuario}/restaurar` → `restaurar()`, `DELETE /painel/usuarios/{usuario}/dois-fatores` → `desligarSegundoFator()`
- `restaurar()`: Devolve uma conta arquivada (03/11/2026). No molde isto vinha pelas ações em lote; aqui é um botão por conta. A trilha registra a volta.
- `desligarSegundoFator()`: Desligar o segundo fator de outra pessoa — 10/10/2026. É a saída de quem perdeu o celular e os códigos de recuperação.

### VisitasController

`VisitasController.php:17`

Visitas do site (09/11/2026, pendência 263): os últimos 30 dias, dia a dia, e as páginas mais abertas. Os números vêm do pacote urbanodev/visitas — sem cookie, sem IP guardado, sem robô, sem quem está logado.

- Rotas: `GET /painel/visitas`
