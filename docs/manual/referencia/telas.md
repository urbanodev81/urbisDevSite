# Telas

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

## Páginas Vue

Coluna "Aberta por": a classe que chama `Inertia::render`.

| Página | O que mostra | Aberta por |
|---|---|---|
| `Auth/ConfirmPassword` | (título: Confirmar senha) | `ConfirmablePasswordController` |
| `Auth/ForgotPassword` | (título: Esqueci a senha) | `PasswordResetLinkController` |
| `Auth/Login` | (título: Entrar) | `AuthenticatedSessionController` |
| `Auth/ResetPassword` | (título: Nova senha) | `NewPasswordController` |
| `Auth/TwoFactorChallenge` | (título: Verificação em duas etapas) | `ShowTwoFactorChallengeController` |
| `Error` | Tela de erro do site e do painel. ⚠️ Ela veio do BootHelpDesk junto com o resto do scaffold e ficou com o TEXTO dele: falava em "chamado removido" e assinava "BootHelpDesk" no topo, num site de banda. |  |
| `Painel/Auditoria/Index` | (título: Trilha de alterações) | `AuditoriaController` |
| `Painel/AvisosDoSite/Index` | Site › Avisos (293, ADR 0008 do Sócrates; aqui desde 01/01/2027, da WJ). | `AvisoDoSiteController` |
| `Painel/Blog/Comentarios` | Comentários do blog (04/11/2026, bloco 3b da 246). Sem filtro, a tela é a FILA de moderação: os que aguardam, do mais antigo ao mais novo. Nada aparece no site sem passar por aqui. | `ComentarioController` |
| `Painel/Blog/Editar` | Escrever e editar um texto do blog (bloco 3a da 246, 04/11/2026). Os campos são os do cabeçalho dos .md (`resources/blog/_MODELO.md`), com o mesmo significado. Publicar = tirar de rascunho; | `TextoController` |
| `Painel/Blog/Index` | Blog no painel (bloco 3a da 246, 04/11/2026). Abas por situação; | `TextoController` |
| `Painel/Blog/Leitores` | Leitores do blog (04/11/2026, bloco 3b da 246): o que foi lido, o que ajudou e o que trouxe contato, texto a texto. A contagem é nossa (sem script de terceiro, sem IP): uma leitura por pessoa por visita, robô fora. | `LeitoresDoBlogController` |
| `Painel/Configuracoes/Editar` | (título: Configuração do site) | `ConfiguracaoController` |
| `Painel/Contatos/Detalhe` | Um contato (04/11/2026, bloco 2 da 246). Responder é fora daqui (e-mail ou WhatsApp, pelos botões); aqui se anota em que pé está. | `ContatoController` |
| `Painel/Contatos/Index` | Contatos (04/11/2026, bloco 2 da 246): quem escreveu pelo formulário da home ou deixou o contato para abrir uma demonstração. Sem filtro, a tela é uma FILA: só os novos, do que espera há mais tempo para o mais recente. | `ContatoController` |
| `Painel/Financeiro/Index` | (título: Financeiro) | `FinanceiroController` |
| `Painel/Inicio` | Início do painel (03/11/2026, bloco 1 da pendência 246). Mostra o que já existe: o blog (lido dos `.md`, como o site lê) e, para quem pode ver a trilha, o que mudou por último no painel. | `PainelController` |
| `Painel/Lancamentos/Index` | (título: Lançamentos) | `LancamentoController` |
| `Painel/Perguntas/Index` | (título: Perguntas) | `PerguntaController` |
| `Painel/Servicos/Index` | (título: Serviços) | `ServicoController` |
| `Painel/Usuarios/Formulario` |  | `UsuarioController` |
| `Painel/Usuarios/Index` | (título: Contas de acesso) | `UsuarioController` |
| `Painel/Usuarios/Partials/DesligarSegundoFator` | A saída de quem perdeu o celular e os códigos de recuperação. Pede a senha de quem está desligando, não a da conta: é essa pessoa que responde pelo ato. | parte de outra página |
| `Painel/Visitas` | Visitas do site (09/11/2026, pendência 263): os últimos 30 dias, dia a dia, e as páginas mais abertas. Contagem do pacote urbanodev/visitas: sem cookie, sem IP guardado, sem robô e sem quem está logado no painel. | `VisitasController` |
| `Profile/Edit` | (título: Minha conta) | `ProfileController` |
| `Profile/Partials/AparelhosConfiaveis` | Os aparelhos em que a pessoa pediu para não digitar o código. A lista existe para ela conferir e remover: confiar sem porta de saída é porta que não fecha. | parte de outra página |
| `Profile/Partials/TwoFactorForm` |  | parte de outra página |
| `Profile/Partials/UpdatePasswordForm` |  | parte de outra página |
| `Profile/Partials/UpdateProfileInformationForm` |  | parte de outra página |

## Componentes e layouts Vue

| Arquivo | O que faz | Usado em |
|---|---|---|
| `Components/AbasDeArquivados.vue` | As duas abas de toda lista com lote: o que está em uso e o que foi arquivado. Arquivar não apaga — é aqui que a pessoa vê para onde foi. | 4 |
| `Components/AcessibilidadeWidget.vue` | Painel de acessibilidade, com FAB próprio no canto inferior ESQUERDO. | — |
| `Components/AppAlert.vue` | O recado de uma ação que já aconteceu. Mesmo nome e mesma API do `AppAlert` do SSB (`message`, `type`, `show`, `@close`) — nome diferente para a mesma coisa é o que impede a unificação depois, e é o defeito mais caro do… | 1 |
| `Components/CaptchaWidget.vue` | O captcha do login do painel (03/11/2026): o MESMO Altcha auto-hospedado do formulário de contato — mesmo desafio (`/captcha/desafio`), mesma verificação (`App\Support\Captcha\Altcha`), e o script em… | 2 |
| `Components/Checkbox.vue` |  | 7 |
| `Components/Chip.vue` | Lista FECHADA de ícones (03/11/2026): o `import *` do molde levava a biblioteca inteira para o build (585 KB). Ícone novo = uma linha aqui. | 9 |
| `Components/DangerButton.vue` | Ação destrutiva. | 3 |
| `Components/EstadoVazio.vue` | Lista FECHADA (03/11/2026): o `import *` levava a biblioteca inteira. | 11 |
| `Components/InputError.vue` |  | 18 |
| `Components/InputLabel.vue` |  | 18 |
| `Components/Modal.vue` |  | — |
| `Components/PageHeader.vue` | Cabeçalho de tela. Mesmo nome do componente do Sócrates e do USI. O título usa a família de display — é a fonte de cartaz de show, e é ela que diz, na primeira olhada, que este painel é da banda e não um admin genérico. | 17 |
| `Components/PrimaryButton.vue` | A ação primária da tela — e há exatamente UMA por tela (CORE §6). Ela é preenchida com a cor da MARCA e não com neutro-escuro, ao contrário do Sócrates. | 19 |
| `Components/SecondaryButton.vue` |  | 15 |
| `Components/SelectComBusca.vue` | Select com busca — 07/10/2026. Mesmo nome e mesmo comportamento do componente do Sócrates, de onde veio (pendência 179). | 1 |
| `Components/TextInput.vue` |  | 16 |
| `Components/TransitionRightCard.vue` | Cartão que entra deslizando pela direita — é o `TransitionRightCard` da casa (SSB, Sócrates), com o nome em português como o resto deste repo. | 1 |
| `Components/TwoStepConfirm.vue` | Confirmação em dois passos, com o MESMO nome do componente do SSB e do BHD. | 9 |
| `Components/Painel/EditorDeTexto.vue` | Editor dos textos do blog (bloco 3a da 246, 04/11/2026). TipTap 3, MIT. | 1 |
| `Components/Painel/MenuConta.vue` |  | 1 |
| `Components/Painel/Sidebar.vue` |  | 1 |
| `Layouts/AuthenticatedLayout.vue` | O shell do painel. Sidebar fixa no desktop, gaveta no celular. O conteúdo tem largura máxima porque tabela de 2000px de largura não se lê. | 18 |
| `Layouts/GuestLayout.vue` |  | 5 |

## Views Blade

| View | O que é | Aberta por |
|---|---|---|
| `app` | Página raiz do PAINEL (Inertia) — 03/11/2026, pendência 246. O site público NÃO usa este arquivo: ele estende `layouts/site.blade.php`. |  |
| `blog.leitores` | Fim de cada texto do blog (bloco 3b da 246, 04/11/2026): "Este texto ajudou?" e os comentários. Entra pelo encaixe `fim_do_texto` do pacote (config/blog.php) e recebe `$post`. |  |
| `blog.mais-lidos` | "Mais lidos" na página de entrada do blog (bloco 3b da 246, 04/11/2026). Encaixe `fim_do_indice`: só aparece em /blog sem filtro, página 1, e só com leitura contada (contagem nossa, ver App\Blog\Leitores). |  |
| `blog.whatsapp` | "Fale com a gente" (bloco 3b da 246, 04/11/2026): botão fixo de WhatsApp em toda página do blog, com a mensagem pronta citando o texto. Encaixe `pagina`; `$post` é null na lista. |  |
| `como-trabalhamos` | "Como trabalhamos" — o método vira argumento de venda. O casco saiu daqui em 23/08/2026 para `layouts/site.blade.php`; ficou o que é desta página. |  |
| `demonstracoes._miniatura` | A miniatura viva de cada cartão da vitrine (10/11/2026, "mais vida nas demonstrações"). Um desenho pequeno, em SVG, do que tem dentro da demonstração, em laço lento. |  |
| `demonstracoes.agendamento` |  |  |
| `demonstracoes.atendimento` |  |  |
| `demonstracoes.calculadora` |  |  |
| `demonstracoes.chamados` | Central de chamados (30/12/2026, pendência 324): o sistema de verdade, em outro endereço, com dado fictício. |  |
| `demonstracoes.comercial` |  |  |
| `demonstracoes.futebol` |  |  |
| `demonstracoes.imobiliaria` |  |  |
| `demonstracoes.index` | A lista das demonstrações. O que entra aqui é o que está em `config/demonstracoes.php`, na ordem de lá. |  |
| `demonstracoes.lancamento` | Ficha de lançamento: os cinco desenhos de página que a base dos sites de imobiliária tem. Cada um é uma CÓPIA ESTÁTICA em `public/demos/lancamento/` (tirada da base com dado inventado; não há sistema rodando atrás). |  |
| `demonstracoes.pergunte` | Pergunte aos dados: IA de verdade lendo a tabela de vendas da oficina de demonstração. A IA, o lead e os tetos moram no Sócrates (`App\Support\PergunteAosDados`); |  |
| `demonstracoes.planilha` |  |  |
| `demonstracoes.relatorio` |  |  |
| `demonstracoes.sites` |  |  |
| `emails.aviso` |  | `AvisoDoPainel` |
| `errors.404` | A 404 do site (18/10/2026). Antes saía a tela padrão do Laravel, "Not Found" em branco e sem marca; é também a página que o nginx entrega para `/.env` e `.php` perdido (`error_page 403 404 = @laravel`). |  |
| `errors.500` | A 500 do site (18/10/2026). Antes saía a tela padrão do Laravel, "500 \| Server Error" sem marca — vista de verdade no envio do contato. |  |
| `layouts.site` | O casco do site — head, header, rodapé, flutuantes e o JS de navegação. |  |
| `painel.blog-previa` | Prévia de texto agendado, ou de qualquer texto do banco (BlogPreviaController). | `BlogPreviaController` |
| `partials.acessibilidade` | Widget de acessibilidade — FAB + painel: tema, tamanho de texto, sublinhar links, espaçamento, pausar animações. Tudo persistido em localStorage. |  |
| `partials.demo-chamada` | O fim de toda demonstração: o caminho para pedir a mesma coisa com os dados de verdade. `$chamada` troca a frase nas que não são painel. |  |
| `partials.demo-estilos` | Estilos comuns das demonstrações: o cabeçalho da página, os filtros, os cartões de número, os cartões de gráfico e as peças que `public/demos/ graficos.js` desenha (classes `ug-*`). |  |
| `partials.demo-porta` | A porta das demonstrações com `pede_contato`: nome, e-mail, telefone, aceite e o nosso captcha, antes de entregar a ferramenta (`DemoLeadController`). |  |
| `partials.demo-topo` | O cabeçalho de toda demonstração: volta, título, e o selo que diz que o dado é inventado. `$selo` troca a frase onde o dado é do próprio visitante. |  |
| `partials.formulario-estilos` | Estilo de formulário do site: campos, consentimento e o widget do captcha. Mora aqui desde que a demonstração da planilha ganhou formulário próprio (11/10/2026); antes vivia só na home. Vai DENTRO de um &lt;style>. |  |
| `partials.galeria-de-telas` | Fotos de um sistema que abrem grandes, cada uma com a sua explicação (31/12/2026). Serve a qualquer página: `$pasta` (endereço das fotos) e `$telas` = [arquivo => ['titulo', 'quem', 'resumo', 'alt', 'pontos' => [...]]]. |  |
| `partials.progresso-navegacao` | Indicador de navegação entre páginas. O site é Blade multi-página: cada clique no menu troca o documento inteiro. |  |
| `partials.redes` | As redes, num lugar só — 23/08/2026. A mesma lista aparecia três vezes (barra do rodapé da home, pilha flutuante da home, e o rodapé da outra página não tinha nenhuma). |  |
| `partials.seo` | SEO e GEO do casco (18/10/2026). Vale para toda página que estende o layout. |  |
| `partials.tokens` | Camada de tokens do site — o ÚNICO lugar com cor literal. Contrato da casa, §0 (socrates/docs/urbis-design/CORE.md): nenhuma cor literal fora daqui. Quem precisa de uma cor usa a variável; |  |
| `partials.trabalho-cartao` | Um trabalho do portfólio. `$item` vem de App\Support\Portfolio, já conferido. Sem a autorização do cliente não há `nome` nem `url`: o cartão mostra só o que o trabalho é. |  |
| `partials.trabalho-estilos` | O cartão de trabalho do portfólio: usado na home e em /trabalhos. |  |
| `partials.video-cartao` | Um vídeo do portfólio (19/12/2026). `$video` vem de App\Support\Portfolio, já conferido. É um link para o YouTube: sem JavaScript, ele abre lá. |  |
| `privacidade` | Política de privacidade (05/11/2026). Nasceu porque o app do LinkedIn pede a URL, mas valia por si: o site já guardava nome, e-mail e telefone pelo contato, pelas demonstrações e pelos comentários. |  |
| `seo.llms` |  |  |
| `seo.sitemap` |  |  |
| `trabalhos` | Os trabalhos da casa, por categoria. A lista vem do Sócrates (App\Support\Portfolio): é lá que se marca o que aparece, em que prateleira e se o nome do cliente pode sair. |  |
| `welcome` | Home do site — a "cidade à noite". O casco (head, header, rodapé, acessibilidade, flutuantes, rolagem suave) saiu daqui em 23/08/2026 para `layouts/site.blade.php`. |  |
