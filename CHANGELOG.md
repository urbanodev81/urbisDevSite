# Changelog

Todas as mudanças relevantes deste projeto.

O formato segue [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/).
**Estamos pré-v1**: tudo vive em `## [Não lançado]

### Adicionado

- **Vídeos no portfólio (19/12/2026).** `/trabalhos` ganhou a seção **Vídeos**,
  e a home mostra os vídeos marcados "destaque na home" no Sócrates. Cada vídeo
  aparece com a capa e um botão de play; o player do YouTube (versão sem cookie)
  só carrega quando o visitante clica e toca ali mesmo, sem sair do site. Sem
  JavaScript, o link abre o vídeo no YouTube. Os vídeos também entram no
  `llms.txt` e no MCP do painel. Vídeo só aparece de cliente que autorizou o nome.` até o Ricardo dizer que
lançou. Não crie número de versão nem date release por conta própria.

> Este arquivo nasceu em 21/09/2026, reconstruído a partir do histórico —
> o repositório tinha dezessete commits de `feat`/`fix` e nenhum changelog,
> enquanto o `.githooks/commit-msg` daqui (idêntico ao dos irmãos) já exigia
> um no commit que fecha um grupo. Daqui para a frente ele cresce pelo fluxo
> normal: marque `[changelog]` no assunto do commit que FECHA o grupo.

## [Não lançado]

- **Adicionado — avisos que abrem para quem visita o site (01/01/2027).** Em Site › Avisos, no painel, dá para criar um recado com texto, imagem, botão e data para sair do ar. Ele abre numa janela na primeira página da visita, nas cores do site, no claro e no escuro. Quem visita pode fechar (volta depois do prazo escolhido) ou marcar "Não mostrar mais"; essa escolha fica só no navegador da pessoa.

- **Adicionado — os trabalhos chegam aos assistentes de IA.** O `/llms.txt` (o resumo do site para ChatGPT, Claude e afins) passa a listar os trabalhos, os mesmos de `/trabalhos`; nome e endereço do cliente só quando ele autorizou no Sócrates. Na home e em `/trabalhos`, os dados estruturados que buscador e assistente leem ganham a lista dos trabalhos autorizados, como obras da UrbisDev.

### Corrigido

- **Aviso de segurança chega mesmo quando o acesso é recusado.** Conta travada e pedido recusado avisavam só quando a página respondia sem erro; nesses casos ela responde com erro, e o aviso se perdia.
- **Alerta de erro sem dado de ninguém.** Quando a falha era no banco, o e-mail de alerta trazia os valores que estavam sendo gravados (nome, CPF). Agora leva só o código do erro e o lugar no sistema. Também não leva mais a resposta de serviço externo nem o código de link de nova senha, e diz em que tela o erro aconteceu.

### Adicionado
- **Galeria de telas que abrem grandes** (31/12/2026). Na página da central de
  chamados, cada foto abre numa janela com a explicação da tela, setas para
  passar à próxima e ampliação, no computador e no celular. São nove telas,
  agora com os gráficos, os relatórios, a bancada e os contratos. A ficha foi para baixo:
  primeiro a pessoa vê o sistema, depois diz quem é.
- **Demonstração "Central de chamados"** (30/12/2026). Página com as telas do
  sistema e uma ficha curta: nome, e-mail ou WhatsApp, e o que a empresa atende.
  Quem preenche entra num espaço só seu, com dados inventados, apagado em 24
  horas. O contato aparece em Contatos, com o ramo. Só aparece no site depois de
  configurada no servidor.
  Cada contato entra até 20 vezes por dia.
- **O Claude lê o painel** (18/12/2026). Servidor MCP só leitura, aberto só
  pelo ssh da VPS (nenhum endereço novo na internet): contatos, visitas, o que
  está no site (serviços, banner, perguntas, trabalhos) e o blog. Cada consulta
  respeita a permissão da tela, e-mail e telefone só saem quando pedidos, e
  tudo fica registrado no log. O painel continua sendo o caminho completo.
- **Suporte e manutenção em "O que fazemos"** (27/11/2026). Quinto cartão da
  home, para empresas que atendem chamados (TI, manutenção predial,
  ar-condicionado, segurança eletrônica), com link para a demonstração de
  atendimento. Sem nome de produto: o cliente final vê a marca da prestadora.
  Entra sozinho no fim da lista e, depois, se edita em Site › Serviços como os
  outros. Com número ímpar de cartões, o último ocupa a linha inteira.
- **PIX na mensalidade** (26/11/2026). Compromisso a receber com valor ganha o
  botão "Cobrar por PIX": QR e copia e cola com o valor e um identificador
  (`C<id>V<vencimento>`) para achar no extrato. O dinheiro cai direto na conta
  (telefone do Ricardo); o PIX não avisa o painel, então o pagamento continua
  sendo registrado à mão. Liga com `FINANCEIRO_PIX_CHAVE`, `_NOME` e `_CIDADE`.

### Mudado
- **O Financeiro passa a usar o pacote `urbanodev/financeiro` 0.1** (26/11/2026),
  em vez das classes próprias: mesma tela, mesmas tabelas (nada migrado),
  mesmo aviso das 08:00. Entram semanal e quinzenal nas periodicidades, e o
  total "por mês" passa a arredondar cada compromisso ao centavo.

- **Financeiro no painel** (26/11/2026). Um lugar para guardar o que vence:
  hospedagem, domínio, mensalidade de cliente ou um simples lembrete, com
  valor, se repete (mensal, trimestral, semestral, anual ou uma vez só) e
  quem paga a quem. "Registrar pagamento" guarda o histórico (data, valor,
  forma) e empurra o próximo vencimento sozinho; pagamento lançado errado se
  estorna, sem apagar. Todo dia às 08:00 sai mensagem no Telegram para o que
  entrou na janela de aviso e, se atrasou, de novo a cada 7 dias. Totais a
  pagar e a receber por mês, e um cartão no Início com o que vence em 30 dias.
  Só o administrador vê.
- **O topo da home virou o palco da vitrine** (25/11/2026), o mesmo do
  urbanodev.com.br: o logo "UD urbisDev" grande no centro, com o selo que se
  desenha e as letras que entram uma a uma; embaixo, a frase do painel e os
  dois botões ("Fale conosco" cheio, "Veja funcionando" só contorno). As ações
  dos nossos projetos flutuam em volta, e os layouts passam em duas faixas, em
  cima e embaixo, agora também no celular. O palco é **escuro nos dois temas**;
  o resto da página segue o tema escolhido. A grade de janelas saiu do topo.
  "Reduzir movimento" continua valendo do mesmo jeito.
- **O topo da home ganhou movimento** (24/11/2026). As ações dos nossos
  projetos ("anunciar imóvel", "receber por PIX", "votar em assembleia"…)
  flutuam sobre a grade de janelas, fogem do cursor, e uma delas acende a cada
  instante. O selo "UD" do cabeçalho se desenha, o nome sobe letra a letra e
  o título entra palavra a palavra. Ao fundo, à direita do texto, passam
  devagar os layouts novos: os sites da Jacob, da J.A. Taveira e da WJ, os
  sete modelos do USI e as cinco fichas de lançamento. No celular os prints
  não aparecem (nem são baixados). Em 25/11 o movimento ficou mais amplo e
  rápido, e quem prefere menos movimento liga **"Reduzir movimento"** no botão
  de acessibilidade (canto inferior esquerdo): as palavras param no lugar e só
  acendem, e os layouts trocam sem rolar. A escolha fica salva e vale na hora.
  O ajuste do sistema operacional não decide mais sozinho, porque com as
  animações do Windows desligadas o topo ficava parado sem a pessoa saber.
- **Erros e sinais de ataque do site chegam pelo Sócrates** (21/11/2026,
  pendência 284). Até aqui o aviso de erro e de segurança do site era só
  e-mail. Agora ele vai também ao Sócrates, que avisa por Telegram e pelo
  aplicativo dele, conforme a marcação da tela Avisos de lá. Vão: erro 500,
  conta travada por senha, rajada de tentativas no login, segundo fator errando
  em série, robô nos formulários (captcha recusado em série) e administrador
  entrando de um endereço nunca visto. O e-mail de quem escreve pelo site nunca
  vai junto, e o da conta do painel vai mascarado.
- **Página do Facebook no site** (20/11/2026). Configurações › Redes ganha o
  campo Facebook: preenchido, o ícone aparece no rodapé e na pilha social e a
  página entra nos dados que o Google lê. Nasce vazio, porque a página antiga
  da Focus Media ainda está virando UrbisDev.
- **Canal do YouTube no site** (20/11/2026). O ícone do canal
  [@urbisDevTech](https://www.youtube.com/@urbisDevTech) aparece no rodapé e na
  pilha social, ao lado do WhatsApp, e o canal entra nos dados que o Google lê.
  O endereço já vem preenchido e se troca em Configurações › Redes.
- **Visitas do site no painel** (09/11/2026, pendência 263). O site passa a
  contar quantas visitas recebe e quais páginas são abertas, pelo pacote
  `urbanodev/visitas`: sem Google Analytics, sem cookie e sem guardar o IP de
  ninguém. Robôs (Google, prévia de link do WhatsApp) e quem está logado no
  painel ficam de fora. A tela Visitas mostra os últimos 30 dias, dia a dia,
  com a comparação com os 30 anteriores e as páginas mais abertas; o Início
  mostra a semana.
- **Perguntas de "Como trabalhamos" no painel** (08/11/2026, bloco 4d). Em
  Site › Perguntas o administrador adiciona, edita, oculta, remove e reordena
  as perguntas para fazer a qualquer fornecedor (pergunta e a linha do "por
  que perguntar", opcional). O título da seção conta sozinho ("Sete
  perguntas…", "Oito perguntas…"). Nasce com as 7 de sempre, e a página saiu
  idêntica à de antes; com o banco fora, valem essas 7. Sem nenhuma ativa, a
  seção some. Sem `FAQPage` no JSON-LD, como decidido em 06/11.
- **Lançamentos da home no painel** (06/11/2026, bloco 4c). Em Site ›
  Lançamentos o administrador adiciona, edita, oculta, remove e reordena os
  slides do banner logo depois do topo: etiqueta, título, texto, botão
  principal, segundo link e nota opcionais, e a imagem, enviada pela própria
  tela e recortada no centro em 1200×750 (a tela mostra o corte antes de
  salvar). Nasce com os 2 slides de sempre (USI e Imóveis Jacob), que saíram do
  `config/lancamentos.php`; com o banco fora, o site mostra esses 2. Sem nenhum
  ativo, o banner some.
- **Serviços da home no painel** (06/11/2026, bloco 4b). Em Site › Serviços o
  administrador adiciona, edita, oculta, remove e reordena as frentes de "O que
  fazemos": título, etiqueta, texto, ícone e cor (de listas fechadas), selo "No
  ar"/"Em construção" e um link opcional. A mesma lista alimenta os cartões da
  home, o catálogo de serviços do JSON-LD e o `llms.txt`, que antes tinham três
  redações diferentes. Nasce com os 4 cartões de sempre; com o banco fora, o
  site mostra esses 4.
- **Configuração do site no painel** (06/11/2026, bloco 4a). Em Site ›
  Configurações o administrador troca o e-mail, o WhatsApp e a mensagem pronta,
  o Instagram e o LinkedIn (o ícone só aparece com o endereço preenchido), a
  descrição da empresa, a imagem de compartilhamento (recortada em 1200×630) e
  os textos do topo e das seções da home. Salvou, está no ar: na home, no
  rodapé, na política de privacidade, no botão do blog, no JSON-LD e no
  `llms.txt`, que antes repetiam o e-mail em 7 lugares. Campo vazio volta ao
  texto de sempre, e com o banco fora o site mostra o texto de sempre.

### Alterado
- **Imagens do painel pelo pacote `urbanodev/midia`** (07–08/11/2026, pendência
  255, etapa 3). O blog (imagem no texto e capa), a imagem de compartilhamento
  e os slides de lançamento passam a ser enviados, tratados e guardados pelo
  pacote (`^0.2.2`). Todos usam a mesma galeria: escolher uma imagem que já
  existe ou subir uma nova, que vem com a medida certa para cada uso (foto WebP
  1600, capa JPEG 1200×630, slide JPEG 1200×750). O pacote anota onde cada
  imagem é usada. Trocar a imagem não apaga mais o arquivo: a imagem que fica
  sem uso vai para a quarentena pela faxina (`midia:faxinar`, que só lista sem
  `--executar`). As imagens de antes foram registradas no pacote sem mover nem
  reescrever nada (migration `registra_imagens_antigas_no_pacote`). As
  ilustrações dos guias continuam na galeria do editor. Saíram
  `GuardaImagens`, `ImagemDoSite`, `ImagemDoBlog` e a galeria própria do painel.
- **Foto ao lado do texto e "ampliar ao clicar" agora vêm do pacote
  `urbanodev/blog` v0.7.0** (06/11/2026). O site não muda: o estilo e o script
  saíram de `views/blog/imagens.blade.php` (apagada) para o pacote, e qualquer
  sistema com o blog ganha o mesmo recurso.
- **Log do "Comentar com o LinkedIn" diz por que falhou.** Quando o LinkedIn
  volta com `?error=`, o log guarda o `error` e o `error_description` (antes
  ficava `{"erro":""}`).
- **Blog mais legível para o Google e para assistentes de IA** (auditoria SEO/GEO
  de 06/11/2026). Todo texto sai assinado (o do painel sem autor leva
  "Ricardo Urbano", trocável em `BLOG_AUTOR_PADRAO`), é anunciado como artigo no
  cartão do LinkedIn/WhatsApp e mostra a trilha Início › Blog › texto. A aba do
  navegador ganha "— UrbisDev" no blog e nos textos. As páginas de tag, seção e
  mês saem do índice e do sitemap (são só listas de títulos); o sitemap passa a
  dizer a data da última mudança de cada texto.

- **Mover a foto no texto e ampliar ao clicar** (06/11/2026). A imagem
  selecionada ganhou Subir e Descer (na barra e no menu do botão direito): passa
  para antes ou depois do parágrafo vizinho, inclusive no celular, onde não há
  arrastar. Com a posição à esquerda ou à direita, o texto continua em volta.
  Nova opção "Ampliar ao clicar", marcada foto por foto: no site, a foto marcada
  abre grande sobre fundo escuro, com a descrição embaixo; fecha com Esc, com
  clique ou no X, e também abre pelo teclado.

- **Galeria de imagens no editor do blog** (05/11/2026). O botão de imagem abre
  um modal com TODA imagem do sistema — as enviadas pelo painel, as capas, as de
  dentro dos textos e as ilustrações dos guias —, com busca, onde cada uma já foi
  usada e "Subir nova" no topo. Escolhida, pede a descrição (vem a última usada),
  o tamanho (pequena, média ou inteira) e a posição (à esquerda ou à direita com
  o texto ao lado, ou no centro). Clique com o botão direito numa imagem do texto
  abre o menu rápido (tamanho, posição, descrição, trocar, remover); a mesma
  barra aparece quando a imagem está selecionada. No site, no celular, a imagem
  sempre fica sozinha na linha.

- **Foto do blog até 8 MB, de verdade** (05/11/2026). O editor prometia 8 MB,
  mas qualquer foto acima de 1 MB morria com "A imagem não subiu": o nginx do
  servidor, o do contêiner e o PHP cortavam antes. Os três agora aceitam 10 MB.

- **Política de privacidade** em `/privacidade` (05/11/2026). Diz, em linguagem
  direta, o que o site guarda (contato, demonstrações, comentários, o "ajudou?"
  e a contagem de leituras), para quê, por quanto tempo (24 meses, com descarte
  automático), com quem os dados passam (Hostinger, Zoho, LinkedIn, WhatsApp e
  as bases públicas das demonstrações) e como pedir para ver, corrigir ou
  apagar. O link fica no rodapé, no sitemap e nas três caixas de aceite. No
  celular, a tabela vira uma ficha por linha.

- **Leitores do blog** (pendência 246, bloco 3b; por enquanto só no dev). No fim
  de cada texto, o leitor responde "Este texto ajudou?" (no "Não", pode contar o
  que faltou) e comenta. Todo comentário passa pela moderação em Painel →
  Comentários antes de aparecer, e a equipe pode responder como "urbisDev". O
  e-mail de quem comenta nunca vai para a página. Quem preferir comenta com o
  LinkedIn e ganha o selo "verificado pelo LinkedIn"; o botão só aparece depois
  que o app do LinkedIn existir. A página do blog ganhou "Mais lidos do mês", e
  toda página do blog tem o botão "Fale com a gente", que abre o WhatsApp
  citando o texto. As leituras são contadas pelo próprio site, sem script de
  terceiro, sem guardar IP e ignorando robôs, e aparecem em Painel → Leitores
  do blog junto com o "ajudou?" e os contatos que vieram de cada texto.
- No painel, o item "Início" do menu deixou de ficar aceso em todas as telas.
- **Blog escrito no painel** (pendência 246, bloco 3a; por enquanto só no dev).
  Em Painel → Blog dá para escrever, agendar e publicar sem deploy. O editor tem
  negrito, itálico, títulos, listas, citação, link, código, imagem e vídeo. A
  imagem é enviada pelo painel, e o site a reduz e tira a localização da foto
  antes de publicar. O vídeo entra colando o link do YouTube ou do Vimeo e vai ao
  ar no player sem cookie. A capa é recortada em 1200×630 para a prévia nas
  redes. Há prévia de rascunho e de agendado. O endereço trava depois que o
  texto vai ao ar, e arquivar tira do site sem apagar. Os `.md` continuam
  valendo como reserva: o `blog:importar` traz os que existem para o painel, e
  com o banco fora o blog segue com os arquivos.

- **Painel em `/painel`, com a caixa de Contatos** (pendência 246, blocos 1 e 2;
  por enquanto só no dev). Login com senha, verificação de segurança e 2º fator
  obrigatório; contas de acesso com perfis Administrador e Redação; trilha de
  alterações. Todo contato do formulário da home e da porta das demonstrações
  agora é **gravado antes do e-mail**: se o e-mail não sai, o contato continua
  guardado e o painel avisa. A caixa mostra quem espera resposta (do mais antigo
  para o mais novo), de onde a pessoa veio (qual demonstração, qual texto do
  blog), a situação (novo, respondido, virou proposta, descartado) e uma nota
  interna; arquivar não apaga. Dá para baixar os dados de uma pessoa que os
  pedir (LGPD), e todo contato é apagado sozinho 24 meses depois de chegar. O
  site público continua de pé com o banco fora: o formulário volta a ir só por
  e-mail.

- **Fontes servidas pelo próprio site** (pendência 248): Bricolage Grotesque,
  Instrument Sans e JetBrains Mono em `public/fonts` (latin e latin-ext, licença
  OFL junto). O bunny.net passou a mandar buscar a Bricolage no
  `cdn.jsdelivr.net`, a CSP barrava e os títulos apareciam na fonte reserva. A
  CSP agora só aceita fonte e estilo de `'self'`.
- "Guias" vira **Blog** (pendência 247): o endereço passa a ser `/blog`, e
  `/guias/...` responde 301 para o mesmo caminho em `/blog`, com a query junto.
  Menu, submenu, rodapé, sitemap e `llms.txt` acompanham. O botão do fim do
  texto leva `?texto=<slug>` ao contato (o `?guia=` antigo segue aceito), e o
  recado começa com "Li o texto … no blog".
- Pacote `urbanodev/blog` v0.3: tags clicáveis com página própria, arquivo por
  ano e mês (`/blog/2026/11`), busca e filtro por seção, tag e mês no topo da
  lista. O resultado da busca sai `noindex` pela seção `robots` do layout.

### Adicionado

- Três textos agendados em `/guias`, um por semana a partir de 03/11: backup na mesma máquina, o deploy que derrubou o site e o captcha que tirou do ar o formulário da Imóveis Jacob. Cada um tem foto de capa (domínio público, guardada no site), hashtags, botões de compartilhar (LinkedIn, WhatsApp, Facebook, X e e-mail) e "Copiar para o LinkedIn". A capa aparece na prévia do link nas redes.
- Calculadora "Quanto a sua planilha custa por mês" em `/demonstracoes/calculadora`: pessoas, horas por semana, salário com encargos e erros viram o custo do mês, do ano e quanto dá para recuperar, com a conta por extenso. Tudo no navegador do visitante; nada é enviado.
- Guias em `/guias`, com o pacote `urbanodev/blog`: textos em Markdown em `src/resources/blog`, publicados pelo github.com, sem banco nem painel. Entram no sitemap e no `llms.txt`, e o link do menu só aparece com o primeiro texto.

### Adicionado
- **Página de erro 500 com a cara do site.** Falha no servidor mostra "Algo
  deu errado do nosso lado", com caminho para o início e o e-mail de contato,
  em vez da tela "Server Error" crua. Não depende do layout, para não quebrar
  junto com ele.
- **Página 404 com a cara do site.** Endereço que não existe mostra "Esta
  página não existe" com caminho para o início, as demonstrações e o contato,
  em vez da tela "Not Found" em branco.
- **O site se apresenta direito a buscador, rede social e assistente de IA.**
  Cada página diz o seu endereço oficial e ganha o cartão de prévia que aparece
  ao colar o link no WhatsApp ou no LinkedIn. A home descreve a empresa, o que
  ela faz e como falar com ela num formato que o Google e as IAs leem sem
  adivinhar. Há também o mapa do site (`/sitemap.xml`), o `robots.txt` (aberto,
  inclusive para os robôs de IA) e um resumo em texto para assistentes de IA
  (`/llms.txt`). Nenhum produto nem cliente aparece pelo nome.

### Alterado
- **A home diz para quem trabalhamos.** O topo troca "SaaS, APIs, automações"
  por sites com painel e sistemas de gestão para imobiliárias, clínicas,
  sindicatos, oficinas e artistas. "O que fazemos" passa de dois para quatro
  cartões: imobiliárias e sites com painel (no ar), clínicas de terapia e
  sindicatos (em construção); "Blogs & Conteúdo" saiu.

### Removido
- No painel, em Configurações, a **etiqueta** e o **texto** do topo
  (25/11/2026). O palco novo mostra só a frase sob o logo, que segue editável
  como "Topo: lema".
- **"Próximos passos"** saiu da home e do menu: anunciava como planejadas as
  plataformas com a marca do cliente, que já estão no ar.
- **Instagram e LinkedIn** saíram do rodapé e dos botões flutuantes: os dois
  não levavam a lugar nenhum. Voltam quando houver perfil.

### Corrigido
- Comando digitado errado no terminal do servidor (um `php artisan` que não
  existe, uma opção inválida) não chega mais como "Erro 500" urgente no
  Telegram. Comando que roda e quebra continua avisando. (285)
- **Login e validação do painel em português** (08/11/2026). O idioma era
  `pt_BR`, mas faltava a pasta `lang/`, e o login respondia "These credentials
  do not match our records". Veio a tradução do molde (Duo e WJ), com os nomes
  dos campos daqui.
- **Demos de lançamento assinam "Urbis Dev"** no rodapé, no lugar de "Urbano Dev".
- **Contato não dá mais 500 quando o e-mail não sai.** Com o SMTP recusando
  a senha, a pessoa preenchia tudo e caía numa tela de erro. Agora o recado
  fica guardado no log, o formulário volta com o que ela escreveu e um aviso
  para tentar de novo ou escrever direto para contato@urbisdev.tech.
- **Formulário das demonstrações também não dá mais 500 sem e-mail.** O lead
  fica no log e a demonstração abre mesmo assim: a pessoa fez a parte dela.
- **O site ganha ícone na aba do navegador**, o mesmo selo "UD" do cabeçalho.
  Até aqui `/favicon.ico` não existia e era o único erro no console.
- **Endereço que não existe mostra a página do site, não a tela crua do
  servidor.** Arquivo protegido (`/.env`) e `.php` que não existe
  (`/wp-login.php`) mostravam o "403 Forbidden" ou o "File not found." cru do
  servidor, em branco e sem marca. Agora mostram a mesma página 404 do site que
  as outras rotas já mostravam.

### Segurança
- **A política de conteúdo (CSP) passa a barrar.** Depois de duas semanas só
  medindo, o navegador de quem visita recusa qualquer script que o site não
  tenha marcado como seu. Os scripts escritos dentro da página ganharam essa
  marca, e os cliques do menu e do modal saíram do HTML para o script.
- **O site começa a medir a política de conteúdo (CSP) antes de ligá-la.** O
  navegador de quem visita passa a contar ao site o que a política barraria —
  sem barrar nada ainda — e o site guarda uma lista curta, sem endereço de
  campanha nem dado de visitante. A primeira medição, em todas as páginas, achou
  só os scripts do próprio site escritos dentro da página; nenhum serviço de
  fora faltando.
- **O site deixa de responder direto pela porta do contêiner.** Ele só é
  alcançado pelo endereço oficial, que passa pelo servidor da frente; antes, as
  portas 8100 e 8443 abriam para a internet por fora do firewall.
- **Um robô no formulário de contato não trava mais o formulário de todo
  mundo.** O site via todos os visitantes como se fossem um só, e o limite de
  envios por minuto valia para a internet inteira junta. Agora cada visitante
  tem o seu.

### Adicionado
- **Demonstração "Pergunte aos dados".** O visitante escreve a pergunta em
  português e uma IA responde lendo a tabela de vendas da oficina de exemplo,
  que fica à vista na página para conferir. Pede o contato antes de abrir e
  tem limite de perguntas por pessoa e por dia. Só aparece no site depois de
  ligada ao Sócrates.
- **Demonstração "Ficha de lançamento".** O mesmo empreendimento (inventado)
  em cinco desenhos de página, do mais simples ao livro de vendas com
  capítulos: são as fichas de lançamento do nosso site de imobiliária, para
  abrir, rolar e comparar. Nada é enviado e nenhum link sai da demonstração.
- **Trabalhos da casa, por tipo.** A home ganha a seção "Trabalhos", com um
  exemplo de cada tipo de site, e a página `/trabalhos` lista todos, com
  captura de tela e a marca "no ar" ou "em construção". A lista vem do
  Sócrates, onde se escolhe o que aparece; cliente que ainda não autorizou
  aparece sem nome e sem link. Com o Sócrates fora do ar o site segue
  mostrando a última lista que recebeu.

### Corrigido
- **Recado com mais de dois links é recusado**, com aviso claro, e código HTML
  colado no texto é descartado — menos spam na fila de quem atende.

### Segurança
- **O captcha do contato deixa a Cloudflare.** O formulário passa a usar o
  Altcha auto-hospedado, o mesmo dos sistemas da casa: o desafio sai do
  próprio site, sem serviço nem chave de terceiro, em português, e cada
  resposta vale uma vez só. O site era o último lugar do ecossistema ainda no
  Turnstile.
- **O site passa a mandar os cabeçalhos de segurança** que os produtos da casa
  já mandavam (HTTPS obrigatório, proteção contra enquadramento e contra troca
  de tipo de arquivo), e **erro interno passa a avisar a equipe** por e-mail.

### Adicionado

- **Demonstração "Suba a sua planilha".** O visitante deixa nome, e-mail e telefone (com a verificação de segurança do site) e escolhe um Excel ou CSV: o painel se monta sozinho, com totais, um gráfico por grupo, a evolução mês a mês quando há coluna de data e a prévia do que foi lido. O arquivo é aberto no próprio navegador e não é enviado. Há também uma planilha de exemplo para quem não tem um arquivo à mão.

- **Três demonstrações novas, que não são painel:** a galeria de sites (escolha
  oficina, banda, clínica ou imobiliária, ponha o nome, a cor e o logo do seu
  negócio e veja o site se vestir na hora; o logo não sai do seu aparelho), o
  agendamento online (serviço, dia e horário livre de um lado, a agenda de quem
  atende do outro, recebendo a marcação) e o relatório automático (o resultado
  do mês escrito sozinho a partir das vendas, com o arquivo em PDF).
- **Demonstrações no site** (`/demonstracoes`): quatro painéis de exemplo para o
  visitante mexer, com dados inventados — campeonato de futebol, comercial de
  uma oficina, funil de uma imobiliária e atendimento com prazos. Filtros que
  mudam números e gráficos na hora, tema claro e escuro, tabela com os mesmos
  números de cada gráfico e o botão "Quero com os meus dados", que leva ao
  contato com o recado já começado. A home ganhou a seção e o menu, o link.
- **O site tem tema claro, além do escuro.** A marca continua nascendo escura
  — "cidade à noite" é identidade, não modo —, mas quem prefere claro troca
  pelo painel de acessibilidade, e a escolha fica guardada no navegador para a
  próxima visita.

- **Página "Como trabalhamos".** O método de trabalho deixou de ser algo que
  só aparecia em conversa e virou argumento de venda no próprio site.

- **Barra de progresso entre as páginas, no lugar de um modal.** Antes a
  navegação abria uma caixa que tomava a tela; agora a espera se anuncia numa
  faixa fina no topo e não interrompe ninguém.

- **Acessibilidade em todas as páginas.** Painel próprio de ajustes, menu com
  animação que respeita "reduzir movimento" do sistema operacional, e todo
  alvo de toque com no mínimo 44 pixels — o tamanho abaixo do qual dedo erra
  botão em tela de celular.

- **Pilha de redes sociais flutuante à direita**, espelhando a barra do rodapé,
  com os ícones nas cores reais de cada rede.

- **O tema do design system aplicado ao site.** Cor literal passou a existir
  em um arquivo só (`partials/tokens.blade.php`) — antes estava espalhada
  pelas views, que é como um tom acaba divergindo entre duas páginas sem
  ninguém perceber.

- **Formulário de contato mais difícil de errar:** máscara no telefone,
  contador de caracteres na mensagem e retorno visível em modal depois do
  envio, no lugar do recarregamento mudo.

- **HTTPS com certificado Let's Encrypt**, com redirecionamento de HTTP para
  HTTPS no Nginx e renovação automática pelo certbot.

- **Ambiente local por HTTP** (`nginx.local.conf`), para rodar o site na
  máquina sem depender de certificado.

### Corrigido
- **E-mails no layout do sistema.** O contato e os alertas ao operador saíam em
  texto cru; agora usam o layout das notificações da casa (`EmailFormatado`).
- **O mesmo recado chegava duas vezes, e o deploy derrubava o site.** Dois
  problemas que apareciam juntos em toda publicação: o contato disparava o
  e-mail em duplicata, e a republicação deixava o site fora do ar por alguns
  segundos em vez de trocar o conteúdo de forma limpa.

- **A rolagem suave não funcionava no Chrome de quem liga "reduzir
  movimento".** O navegador desliga a rolagem nativa nesse caso e a página
  ficava dando saltos secos. Passou a ser feita quadro a quadro, mantendo o
  movimento suave sem ignorar a preferência de quem pediu menos animação.

- **A publicação automática falhava em todos os seis runs.** O fluxo apontava
  para uma versão `@v5` das actions de deploy que nunca existiu. As versões
  foram fixadas nas reais — e passaram a ser fixadas por princípio, não por
  conveniência.

- **A publicação apagava arquivos vivos do servidor.** O `rsync --delete`
  levava junto o runtime da VPS; e o modo de arquivamento re-aplicava as
  permissões do checkout sobre `src/bootstrap/cache`, tirando a escrita do
  `www-data` — o tipo de falha que não dá erro na hora e aparece depois.

- **O formulário aceitava contato sem como responder.** Telefone virou
  obrigatório e a mensagem passou a exigir 50 caracteres, o que também cortou
  os envios de uma palavra só.

### Alterado

- **O casco do site virou um layout Blade; cada página estende, não copia.**
  Antes toda página carregava a própria cópia do cabeçalho, do rodapé e dos
  widgets, e a duplicação já tinha cobrado: o painel de acessibilidade existia
  duas vezes, os alvos de toque de 44px tinham sido corrigidos só na página
  nova, e o rodapé de uma página tinha as redes sociais e o da outra não.
