# Classes: Support

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

26 classes. Índice geral em [README.md](README.md).

Pastas: [app/Support](#appsupport) · [app/Support/Alertas](#appsupportalertas) · [app/Support/Auditoria](#appsupportauditoria) · [app/Support/Avisos](#appsupportavisos) · [app/Support/Captcha](#appsupportcaptcha) · [app/Support/Contatos](#appsupportcontatos) · [app/Support/Financeiro](#appsupportfinanceiro) · [app/Support/Security](#appsupportsecurity)

## app/Support

### AvisosDoSite

`AvisosDoSite.php:23`

Os avisos que abrem para o visitante (pacote `urbanodev/aviso-no-site`, 293).

- Métodos: `noAr()`, `esquecer()`
- Usada por: `AppServiceProvider`, `AvisoDoSiteController`

### ConfiguracaoDoSite

`ConfiguracaoDoSite.php:30`

O catálogo da configuração do site (bloco 4a da pendência 246, 06/11/2026). Copiado do Duo (`parceiros/duo-pati-e-guita`) e enxugado.

- `__invoke()`: As views chamam `$site('contato.email')` (compartilhado no AppServiceProvider).
- `comEnfase()`: O título com *destaque* vira HTML: escapa tudo e só então troca os asteriscos por &lt;em>.
- `telefone()`: "+55 11 97686-2551", derivado do WhatsApp — o telefone não se digita duas vezes.
- `imagemOg()`: URL pública da imagem OG gravada, ou o arquivo de sempre.
- `gravarImagem()`: Grava o caminho de uma imagem já guardada pelo pacote urbanodev/midia e registra o uso. A anterior NÃO é apagada (255, 07/11/2026): sem uso, a faxina do pacote a põe na quarentena.
- `regras()`: Regras de validação, derivadas do catálogo. ⚠️ O ponto da chave vai escapado: `valores.contato.email` faria o validador procurar três níveis, a regra não casaria com nada e a tela diria "salvo" sem…
- Outros métodos: `todas()`, `valor()`, `whatsappUrl()`, `perfis()`, `gravar()`, `esquecer()`, `paraTela()`, `rotulosDosGrupos()`
- Usada por: `ConfiguracaoController`, `database/migrations/2026_11_07_100000_registra_imagens_antigas_no_pacote.php`, `database/migrations/2026_12_17_100000_lema_novo_do_topo.php`
- Testes: `ConfiguracaoDoSiteTest`, `ImagensAntigasNoPacoteTest`, `TopoComMovimentoTest`

### DadosPublicos

`DadosPublicos.php:21`

Dados públicos brasileiros para as demonstrações (20/10/2026): CEP (ViaCEP, com a BrasilAPI de reserva), CNPJ e feriados nacionais (BrasilAPI).

- `cnpj()`: Só o que a galeria veste: nome, cidade e o ramo que escolhe o tipo de site.
- Outros métodos: `cep()`, `feriados()`, `cnpjValido()`
- Usada por: `DemoDadosController`, `routes/web.php`

### DemonstracaoDeChamados

`DemonstracaoDeChamados.php:21`

A porta da demonstração "Central de chamados" (30/12/2026, pendência 324).

- `quem()`: O resumo do contato, para contar entradas por dia sem guardar o contato na conta.
- `enderecoDeEntrada()`: Endereço de entrada com um bilhete novo.
- `ramoLegivel()`: O ramo como o painel mostra: o rótulo da lista ou o que a pessoa escreveu em "Outro".
- Outros métodos: `configurada()`
- Usada por: `DemoLeadController`, `config/demonstracoes.php`
- Testes: `DemonstracaoDeChamadosTest`

### LancamentosDoSite

`LancamentosDoSite.php:28`

O banner de lançamentos logo depois do hero (bloco 4c da 246, 06/11/2026).

- `url()`: Endereço público da imagem gravada (disco `public` ou arquivo de `public/`).
- Outros métodos: `lista()`, `esquecer()`
- Usada por: `Lancamento`, `LancamentoController`, `SiteConteudoTool`, `database/migrations/2026_11_06_210000_cria_lancamentos.php`, `database/migrations/2026_12_18_110000_lancamentos_sob_medida_wj_garden.php`
- Testes: `LancamentosDoSiteTest`

### PaginasPublicas

`PaginasPublicas.php:16`

As páginas que o site quer ver em buscador e assistente de IA, com o nome de cada uma (18/10/2026). Alimenta `/sitemap.xml` e `/llms.txt`.

- Métodos: `todas()`, `ultimasMudancas()`
- Usada por: `routes/web.php`

### Perfis

`Perfis.php:23`

Nome legível de um perfil.

- Métodos: `rotulo()`, `descricao()`
- Usada por: `CriarUsuario`, `HandleInertiaRequests`, `User`, `UsuarioController`, `database/seeders/PerfisESeguranca.php`
- Testes: `AparelhoConfiavelTest`, `AvisoAoOperadorTest`, `AvisosDoSiteTest`, `BlogNoBancoTest` e mais 17

### PerguntasDoSite

`PerguntasDoSite.php:23`

As perguntas de "Como trabalhamos" (bloco 4d da pendência 246, 08/11/2026).

- `quantasPorExtenso()`: "Sete perguntas", "Uma pergunta", "13 perguntas": o título acompanha a lista.
- Outros métodos: `lista()`, `esquecer()`
- Usada por: `Pergunta`, `database/migrations/2026_11_08_120000_cria_perguntas.php`
- Testes: `PerguntasDoSiteTest`

### PergunteAosDados

`PergunteAosDados.php:19`

A ponte da demonstração "Pergunte aos dados" com o Sócrates (pendência 203).

- `visitante()`: Quem é este visitante para a contagem do Sócrates. Sai do contato, com a chave da aplicação: a mesma pessoa cai no mesmo teto em outro aparelho, e o Sócrates não precisa do e-mail para contar.
- `contexto()`: A tabela como a IA recebe: texto, uma linha por mês, serviço ou pessoa.
- Outros métodos: `configurada()`, `dados()`, `registrarLead()`, `perguntar()`
- Usada por: `DemoIaController`, `DemoLeadController`, `config/demonstracoes.php`, `routes/web.php`

### Portfolio

`Portfolio.php:31`

Os trabalhos que o site mostra, lidos do Sócrates (pendência 203). O site continua sem banco: o que vem de lá fica no cache de arquivo, em duas cópias. A `fresca` vence em `portfolio.minutos` e é a que as páginas usam; a `ultima` não vence e é o que sobra quando o Sócrates não responde — o portfólio envelhece, não some.

- `temItens()`: Há o que mostrar em /trabalhos: trabalho ou vídeo.
- `videos()`: Os vídeos, na ordem do Sócrates. Cópia guardada antes de 19/12 não tem a chave.
- `videosParaHome()`: Na home, só os marcados "destaque" no Sócrates; sem nenhum, a seção não existe.
- `linkDoVideo()`: O endereço do vídeo no YouTube, para quem abre fora do site ou sem JavaScript.
- `porCategoria()`: As categorias que têm trabalho, cada uma com os seus, na ordem do Sócrates.
- `paraHome()`: O que a home mostra (18/12/2026, em-voo `urbisdev-vitrine-e-portfolio.md`, F3).
- `caminhoDaCaptura()`: Onde a cópia de uma captura mora no disco, ou null se o nome não é dos nossos.
- Outros métodos: `dados()`
- Usada por: `PaginasPublicas`, `SiteConteudoTool`, `bootstrap/app.php`, `config/portfolio.php`, `routes/web.php`
- Testes: `McpDoPainelTest`, `PortfolioNaHomeTest`, `VideosDoPortfolioTest`

### ServicosDoSite

`ServicosDoSite.php:26`

A lista de "O que fazemos" (bloco 4b da pendência 246, 06/11/2026). Os 4 cartões da home estavam escritos três vezes, com redações diferentes: no `welcome`, no `OfferCatalog` do `partials/seo` e no `seo/llms`. Agora as três saídas leem `lista()`, e quem mexe é a tela Site › Serviços.

- `paraOCatalogo()`: Os itens do `OfferCatalog` do JSON-LD. A descrição é o texto do cartão; em construção, a frase diz isso (o buscador não vê o selo).
- `svg()`: O miolo do `<svg>` de um ícone da lista; chave desconhecida cai no painel.
- `opcoes()`: Opções para a tela do painel (ícone com o desenho, para a pré-visualização).
- Outros métodos: `lista()`, `esquecer()`
- Usada por: `Servico`, `ServicoController`, `SiteConteudoTool`, `database/migrations/2026_11_06_200000_cria_servicos.php`, `database/migrations/2026_11_27_100000_semeia_central_de_chamados.php`, `database/migrations/2026_12_18_100000_semeia_sistema_sob_medida.php`
- Testes: `ServicosDoSiteTest`

### TemUuid

`TemUuid.php:21` · trait

UUID v7 na criação, e a rota resolve por ele. Vale para o que é exposto por URL — show, integrante, vídeo, foto, pedido de contratação. Não é universal por gosto: id sequencial na URL conta quantos pedidos de contratação a banda recebeu e permite passear pelos vizinhos. Música e pergunta seguem com id, porque nunca aparecem em URL pública.

- `resolveRouteBindingQuery()`: Valor que não é UUID vira 404. Sem isto, `/painel/shows/abc` levava "abc" direto à coluna `uuid` do Postgres (22P02) e todo link torto do painel virava "erro interno" — pendência 133 (29/09/2026).
- Outros métodos: `bootTemUuid()`, `getRouteKeyName()`
- Usada por: `BlogComentario`, `Contato`, `Texto`, `User`

### VisitasDoSite

`VisitasDoSite.php:18`

Os números de visita na forma que o painel mostra (09/11/2026, 263). Período = os 30 dias que terminam hoje (no fuso do contador); a comparação é com os 30 dias antes deles — número solto não diz se 340 é bom ou ruim. Banco fora: devolve `null` e a tela diz que não deu para ler.

- `daSemana()`: O resumo curto do Início: últimos 7 dias contra os 7 anteriores.
- Outros métodos: `paraOPainel()`
- Usada por: `PainelController`, `VisitasController`, `VisitasTool`

## app/Support/Alertas

### AlertaDeErro

`AlertaDeErro.php:34`

Avisa o OPERADOR de um erro não tratado (o "500"): pelo Sócrates e por e-mail.

- Métodos: `avisar()`
- Usada por: `bootstrap/app.php`
- Testes: `AvisoAoOperadorTest`, `TetoDeCincoTentativasTest`

### EmailFormatado

`EmailFormatado.php:33`

E-mail no layout padrão do sistema — o mesmo das notificações (cabeçalho com a marca, corpo em cartão, botão, rodapé) — para quem não é uma Notification.

- `textoCorrido()`: Para corpo que já vem montado como texto: "Rótulo: valor" (rótulo curto, sem espaço antes dos dois-pontos) vira campo; o resto vira parágrafo.
- Outros métodos: `para()`, `assunto()`, `titulo()`, `paragrafo()`, `campo()`, `campos()`, `botao()`, `remetente()`, `responderPara()`, `assinatura()`, `enviar()`, `mensagem()`
- Usada por: `AlertaDeErro`, `AlertaDeSeguranca`, `ContactController`, `DemoLeadController`, `LeitoresController`

### ErroParaFora

`ErroParaFora.php:21`

O que de um erro pode SAIR do servidor, por e-mail ou para o Sócrates (pendência 312).

- `chave()`: Para o freio de repetição, nunca para fora: separa dois defeitos que a mensagem acima deixou iguais. Do SQL entra o texto com `?`, sem os valores.
- `url()`: O endereço sem a query string e sem o segredo que vai no caminho (redefinir senha).
- `caminho()`: Método e caminho, com o mesmo cuidado.
- `local()`: O primeiro ponto do nosso código: todo erro de SQL nasce na mesma linha do `vendor/`.
- `pilha()`: A pilha só com arquivo e linha: a do PHP traz o começo dos argumentos, e um CPF cabe inteiro.
- Outros métodos: `mensagem()`
- Usada por: `AlertaDeErro`
- Testes: `AvisoQueChegaSemDadoTest`

## app/Support/Auditoria

### Auditable

`Auditable.php:30` · trait

Trilha de alterações. Pendura nos eventos do Eloquent e grava quem mudou o quê, de que para que.

- Ligações: `auditorias()` morphMany `Auditoria`
- Métodos: `bootAuditable()`
- Usada por: `AvisoDoSite`, `BlogComentario`, `Compromisso`, `Configuracao`, `Contato`, `Lancamento` e mais 5

## app/Support/Avisos

### AvisoAoOperador

`AvisoAoOperador.php:30`

Conta ao OPERADOR (nós) o que aconteceu no site, pelo Sócrates — 284 F3.

- `semContato()`: Rede de segurança para texto que não escrevemos (mensagem de exceção com o SQL e os valores dentro): e-mail inteiro e sequência de 10+ dígitos (telefone, CPF) saem antes de ir ao Sócrates. O e-mail já
- `mascarar()`: `ricardo@x.com` → `r***@x.com`. Diz QUAL conta sem pôr o endereço inteiro no Telegram.
- Outros métodos: `relatar()`
- Usada por: `AlertaDeErro`, `AlertaDeSeguranca`, `AvisadorDoSite`
- Testes: `AvisoAoOperadorTest`

### EventoDoSistema

`EventoDoSistema.php:24` · enum

O catálogo de avisos do urbisdev (pendência 284 F3, ADR 0006 do Sócrates).

- Valores: `Erro500` = `'erro.500'`, `ContaTravada` = `'seguranca.conta_travada'`, `RajadaNoLogin` = `'seguranca.rajada_login'`, `SegundoFatorEmSerie` = `'seguranca.segundo_fator_em_serie'`, `RoboNoFormulario` = `'seguranca.robo_no_formulario'`, `AcessoDeIpNovo` = `'seguranca.acesso_ip_novo'`, `VencimentoProximo` = `'financeiro.vencimento_proximo'`, `VencimentoAtrasado` = `'financeiro.vencimento_atrasado'`
- `paraOperador()`: Todos vão ao Sócrates. Fica escrito para o dia em que um não for.
- `severidade()`: A urgência que vai no corpo. O Sócrates só a usa para chave que ele não conhece; para as do catálogo dele, quem decide é ele. Null = não manda.
- Usada por: `AlertaDeErro`, `AlertaDeSeguranca`, `AppServiceProvider`, `AvisadorDoSite`, `AvisoAoOperador`, `IpsDeAcesso` e mais 1
- Testes: `AvisoAoOperadorTest`, `FinanceiroTest`

### IpsDeAcesso

`IpsDeAcesso.php:23`

"Administrador entrou de um IP nunca visto" — o sinal que ficou no lugar do país pelo IP (decisão D do ADR 0006, 284). Sem base GeoLite2 e sem mandar IP para serviço de fora. Molde: WJ.

- Métodos: `registrar()`
- Usada por: `AppServiceProvider`
- Testes: `AvisoAoOperadorTest`

### SinaisDoLogin

`SinaisDoLogin.php:17`

Os sinais de ataque que nascem no login e nos formulários públicos (decisão D do ADR 0006, 284 F3; molde da WJ). Cada método conta uma ocorrência e, na que alcança o limite, avisa o operador. Nenhum deles lança: é chamado no meio de uma recusa.

- `falhaDeSenha()`: Senha errada ou tentativa barrada pelo teto: soma para a rajada.
- `falhaDoSegundoFator()`: Código do segundo fator errado. A senha desta conta estava CERTA.
- `roboNoFormulario()`: Robô num formulário público (contato, demonstração, comentário). O site não tem campo-isca como a WJ: a armadilha daqui é o Altcha.
- Usada por: `ContactController`, `DemoLeadController`, `LeitoresController`, `LoginRequest`, `StoreTwoFactorChallengeController`
- Testes: `AvisoAoOperadorTest`

### SinalDeAtaque

`SinalDeAtaque.php:23`

Contador com janela para os sinais de ataque que um evento sozinho não diz (decisão D do ADR 0006, 284). Uma senha errada é a dona esquecida; vinte em dez minutos, de três IPs, não é.

- `contar()`: Conta mais uma ocorrência e diz se ESTA alcançou o limite.
- Usada por: `SinaisDoLogin`
- Testes: `AvisoAoOperadorTest`

## app/Support/Captcha

### Altcha

`Altcha.php:46`

Altcha auto-hospedado no formulário de contato — 29/09/2026. Até esta data o site era o único do ecossistema ainda no Cloudflare Turnstile. Os sete sistemas migraram em 20/09; o site ficou por último. Aqui é a versão ENXUTA do `AltchaVerifier` dos irmãos: sem driver, sem provider, sem rollback para o Turnstile — o site tem um formulário só e o valor dele é continuar pequeno (ver CLAUDE.md).

- Métodos: `criarDesafio()`, `verificar()`
- Usada por: `Captcha`, `ContactController`, `DemoLeadController`, `LeitoresController`, `config/services.php`, `routes/web.php`
- Testes: `Pest`

## app/Support/Contatos

### CaixaDeContatos

`CaixaDeContatos.php:28`

Onde o lead do site é guardado ANTES do e-mail (04/11/2026, bloco 2 da 246).

- `contarAoSocrates()`: Conta ao Sócrates (`lead.recebido`). Desligado por `SOCRATES_LEADS` até o endpoint de lá existir; a outbox decide e não grava nada se estiver.
- `demoValida()`: Só o slug de uma demonstração que existe. O endereço escolhe; nunca escreve.
- `textoValido()`: Só o slug de um texto do blog que existe.
- Outros métodos: `guardar()`, `emailEnviado()`, `emailFalhou()`
- Usada por: `ContactController`, `DemoLeadController`
- Testes: `RetencaoEOutboxTest`

## app/Support/Financeiro

### AvisadorDoSite

`AvisadorDoSite.php:20` · implementa `Avisador`

Por onde o aviso de vencimento do `financeiro:avisar` (pacote) sai: outbox → Sócrates → Telegram, como todo aviso ao operador. O `AvisoAoOperador` só grava na outbox e nunca lança; a entrega tenta por 72 h. Por isso devolve true: o aviso está na fila, a trava pode ser gravada.

- Métodos: `avisar()`
- Usada por: `config/financeiro.php`

## app/Support/Security

### AlertaDeSeguranca

`AlertaDeSeguranca.php:30`

Avisa o OPERADOR (nós) de um evento de segurança: pelo Sócrates e por e-mail.

- Métodos: `avisar()`
- Usada por: `AppServiceProvider`, `IpsDeAcesso`, `SinaisDoLogin`
- Testes: `AvisoQueChegaSemDadoTest`
