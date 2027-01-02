# Rotas

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

121 rotas. "Proteção" lista só o que muda o acesso (login, permissão, limite, assinatura).

## blog

| Método | Endereço | Atende | Proteção |
|---|---|---|---|
| GET | `/blog` | `BlogController` `index()` |  |
| GET | `/blog/estilo.css` | `BlogController` `estilo()` |  |
| GET | `/blog/compartilhar.js` | `BlogController` `script()` |  |
| GET | `/blog/secao/{secao}` | `BlogController` `secao()` |  |
| GET | `/blog/tag/{tag}` | `BlogController` `tag()` |  |
| GET | `/blog/{ano}/{mes}` | `BlogController` `arquivo()` |  |
| GET | `/blog/{ano}` | `BlogController` `arquivo()` |  |
| GET | `/blog/{slug}` | `BlogController` `show()` |  |
| POST | `/blog/{slug}/lido` | `LeitoresController` `lido()` | limite 60,1,blog-lido |
| POST | `/blog/{slug}/ajudou` | `LeitoresController` `ajudou()` | limite 20,1,blog-voto |
| POST | `/blog/{slug}/comentarios` | `LeitoresController` `comentar()` | limite 5,1,blog-comentario |
| GET | `/blog/entrar/linkedin` | `LinkedinController` `entrar()` | limite 10,1,blog-linkedin |
| GET | `/blog/entrar/linkedin/retorno` | `LinkedinController` `retorno()` | limite 10,1,blog-linkedin |
| POST | `/blog/entrar/linkedin/sair` | `LinkedinController` `sair()` |  |

## demonstracoes

| Método | Endereço | Atende | Proteção |
|---|---|---|---|
| GET | `/demonstracoes` | função no arquivo de rotas |  |
| GET | `/demonstracoes/{slug}` | função no arquivo de rotas |  |
| GET | `/demonstracoes/dados/cep/{cep}` | `DemoDadosController` `cep()` | limite 30,1,dados |
| GET | `/demonstracoes/dados/cnpj/{cnpj}` | `DemoDadosController` `cnpj()` | limite 30,1,dados |
| GET | `/demonstracoes/dados/feriados` | `DemoDadosController` `feriados()` | limite 30,1,dados |
| POST | `/demonstracoes/{slug}/liberar` | `DemoLeadController` `store()` | limite 10,1 |
| GET | `/demonstracoes/chamados/entrar` | `DemoLeadController` `entrarNosChamados()` | limite 6,1,demo-chamados |
| POST | `/demonstracoes/pergunte/perguntar` | `DemoIaController` `perguntar()` | limite 10,1 |

## painel

| Método | Endereço | Atende | Proteção |
|---|---|---|---|
| GET | `/painel` | `PainelController` `index()` | login |
| GET | `/painel/contatos` | `ContatoController` `index()` | login, `leads.ver` |
| GET | `/painel/contatos/{contato}` | `ContatoController` `show()` | login, `leads.ver` |
| PUT | `/painel/contatos/{contato}` | `ContatoController` `update()` | login, `leads.gerenciar` |
| DELETE | `/painel/contatos/{contato}` | `ContatoController` `destroy()` | login, `leads.gerenciar` |
| PATCH | `/painel/contatos/{contato}/restaurar` | `ContatoController` `restaurar()` | login, `leads.gerenciar` |
| GET | `/painel/contatos/{contato}/exportar` | `ContatoController` `exportar()` | login, `leads.gerenciar`, limite 20,1,exportar-titular |
| GET | `/painel/blog/previa/{slug}` | `BlogPreviaController` | login, `blog.gerenciar` |
| GET | `/painel/blog/textos` | `TextoController` `index()` | login, `blog.gerenciar` |
| GET | `/painel/blog/textos/novo` | `TextoController` `create()` | login, `blog.gerenciar` |
| POST | `/painel/blog/textos` | `TextoController` `store()` | login, `blog.gerenciar` |
| GET | `/painel/blog/textos/{texto}` | `TextoController` `edit()` | login, `blog.gerenciar` |
| PUT | `/painel/blog/textos/{texto}` | `TextoController` `update()` | login, `blog.gerenciar` |
| DELETE | `/painel/blog/textos/{texto}` | `TextoController` `destroy()` | login, `blog.gerenciar` |
| PATCH | `/painel/blog/textos/{texto}/restaurar` | `TextoController` `restaurar()` | login, `blog.gerenciar` |
| GET | `/painel/blog/textos/{texto}/previa` | `BlogPreviaController` `doBanco()` | login, `blog.gerenciar` |
| GET | `/painel/midia/imagens` | `ImagensController` `index()` | login |
| POST | `/painel/midia/imagens` | `ImagensController` `store()` | login, limite 60,1 |
| GET | `/painel/midia/arquivos/{uuid}` | `ArquivosController` `baixar()` | login, limite 120,1 |
| GET | `/painel/imagens` | `ImagensController` `index()` | login, `midia.usar` |
| GET | `/painel/visitas` | `VisitasController` | login, `visitas.ver` |
| GET | `/painel/blog/comentarios` | `ComentarioController` `index()` | login, `blog.gerenciar` |
| PUT | `/painel/blog/comentarios/{comentario}` | `ComentarioController` `update()` | login, `blog.gerenciar` |
| DELETE | `/painel/blog/comentarios/{comentario}` | `ComentarioController` `destroy()` | login, `blog.gerenciar` |
| PATCH | `/painel/blog/comentarios/{comentario}/restaurar` | `ComentarioController` `restaurar()` | login, `blog.gerenciar` |
| GET | `/painel/blog/leitores` | `LeitoresDoBlogController` | login, `blog.gerenciar` |
| GET | `/painel/usuarios` | `UsuarioController` `index()` | login, `usuarios.ver` |
| GET | `/painel/usuarios/criar/novo` | `UsuarioController` `create()` | login, `usuarios.gerenciar` |
| POST | `/painel/usuarios` | `UsuarioController` `store()` | login, `usuarios.gerenciar` |
| GET | `/painel/usuarios/{usuario}/editar` | `UsuarioController` `edit()` | login, `usuarios.gerenciar` |
| PUT | `/painel/usuarios/{usuario}` | `UsuarioController` `update()` | login, `usuarios.gerenciar` |
| DELETE | `/painel/usuarios/{usuario}` | `UsuarioController` `destroy()` | login, `usuarios.gerenciar` |
| PATCH | `/painel/usuarios/{usuario}/restaurar` | `UsuarioController` `restaurar()` | login, `usuarios.gerenciar` |
| DELETE | `/painel/usuarios/{usuario}/dois-fatores` | `UsuarioController` `desligarSegundoFator()` | login, `usuarios.gerenciar`, limite 6,1,desligar-2fa |
| GET | `/painel/financeiro` | `FinanceiroController` `index()` | login, `financeiro.gerenciar` |
| POST | `/painel/financeiro` | `FinanceiroController` `store()` | login, `financeiro.gerenciar` |
| PUT | `/painel/financeiro/{compromisso}` | `FinanceiroController` `update()` | login, `financeiro.gerenciar` |
| POST | `/painel/financeiro/{compromisso}/arquivar` | `FinanceiroController` `arquivar()` | login, `financeiro.gerenciar` |
| POST | `/painel/financeiro/{compromisso}/reativar` | `FinanceiroController` `reativar()` | login, `financeiro.gerenciar` |
| POST | `/painel/financeiro/{compromisso}/pagamentos` | `FinanceiroController` `pagar()` | login, `financeiro.gerenciar` |
| POST | `/painel/financeiro/{compromisso}/pagamentos/{pagamento}/estornar` | `FinanceiroController` `estornar()` | login, `financeiro.gerenciar` |
| GET | `/painel/site/configuracoes` | `ConfiguracaoController` `edit()` | login, `configuracoes.gerenciar` |
| PUT | `/painel/site/configuracoes` | `ConfiguracaoController` `update()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/configuracoes/imagem/{chave}` | `ConfiguracaoController` `imagem()` | login, `configuracoes.gerenciar`, limite 20,1 |
| GET | `/painel/site/servicos` | `ServicoController` `index()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/servicos` | `ServicoController` `store()` | login, `configuracoes.gerenciar` |
| PUT | `/painel/site/servicos/{servico}` | `ServicoController` `update()` | login, `configuracoes.gerenciar` |
| DELETE | `/painel/site/servicos/{servico}` | `ServicoController` `destroy()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/servicos/{servico}/mover` | `ServicoController` `mover()` | login, `configuracoes.gerenciar` |
| GET | `/painel/site/lancamentos` | `LancamentoController` `index()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/lancamentos` | `LancamentoController` `store()` | login, `configuracoes.gerenciar`, limite 20,1 |
| PUT | `/painel/site/lancamentos/{lancamento}` | `LancamentoController` `update()` | login, `configuracoes.gerenciar`, limite 20,1 |
| DELETE | `/painel/site/lancamentos/{lancamento}` | `LancamentoController` `destroy()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/lancamentos/{lancamento}/mover` | `LancamentoController` `mover()` | login, `configuracoes.gerenciar` |
| GET | `/painel/site/avisos` | `AvisoDoSiteController` `index()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/avisos` | `AvisoDoSiteController` `store()` | login, `configuracoes.gerenciar`, limite 20,1 |
| POST | `/painel/site/avisos/{aviso}` | `AvisoDoSiteController` `update()` | login, `configuracoes.gerenciar`, limite 20,1 |
| PATCH | `/painel/site/avisos/{aviso}/alternar` | `AvisoDoSiteController` `alternar()` | login, `configuracoes.gerenciar` |
| DELETE | `/painel/site/avisos/{aviso}` | `AvisoDoSiteController` `destroy()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/avisos/{aviso}/restaurar` | `AvisoDoSiteController` `restore()` | login, `configuracoes.gerenciar` |
| GET | `/painel/site/perguntas` | `PerguntaController` `index()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/perguntas` | `PerguntaController` `store()` | login, `configuracoes.gerenciar` |
| PUT | `/painel/site/perguntas/{pergunta}` | `PerguntaController` `update()` | login, `configuracoes.gerenciar` |
| DELETE | `/painel/site/perguntas/{pergunta}` | `PerguntaController` `destroy()` | login, `configuracoes.gerenciar` |
| POST | `/painel/site/perguntas/{pergunta}/mover` | `PerguntaController` `mover()` | login, `configuracoes.gerenciar` |
| GET | `/painel/auditoria` | `AuditoriaController` | login, `auditoria.ver` |
| GET | `/painel/perfil` | `ProfileController` `edit()` | login |
| PATCH | `/painel/perfil` | `ProfileController` `update()` | login |
| GET | `/painel/login` | `AuthenticatedSessionController` `create()` | só visitante |
| POST | `/painel/login` | `AuthenticatedSessionController` `store()` | só visitante, limite 5,1,login |
| GET | `/painel/forgot-password` | `PasswordResetLinkController` `create()` | só visitante |
| POST | `/painel/forgot-password` | `PasswordResetLinkController` `store()` | só visitante, limite 5,1,esqueci-senha |
| GET | `/painel/reset-password/{token}` | `NewPasswordController` `create()` | só visitante |
| POST | `/painel/reset-password` | `NewPasswordController` `store()` | só visitante, limite 5,1,redefinir-senha |
| GET | `/painel/two-factor-challenge` | `ShowTwoFactorChallengeController` | só visitante |
| POST | `/painel/two-factor-challenge` | `StoreTwoFactorChallengeController` | só visitante, limite 5,1,2fa |
| GET | `/painel/confirm-password` | `ConfirmablePasswordController` `show()` | login |
| POST | `/painel/confirm-password` | `ConfirmablePasswordController` `store()` | login |
| PUT | `/painel/password` | `PasswordController` `update()` | login |
| POST | `/painel/two-factor/enable` | `EnableTwoFactorController` | login |
| POST | `/painel/two-factor/confirm` | `ConfirmTwoFactorController` | login, limite 6,1,2fa-confirmar |
| DELETE | `/painel/two-factor/disable` | `DisableTwoFactorController` | login |
| DELETE | `/painel/two-factor/aparelhos/{aparelho}` | `AparelhosConfiaveisController` `destroy()` | login |
| DELETE | `/painel/two-factor/aparelhos` | `AparelhosConfiaveisController` `destroyAll()` | login |
| POST | `/painel/logout` | `AuthenticatedSessionController` `destroy()` | login |

## demais endereços

| Método | Endereço | Atende | Proteção |
|---|---|---|---|
| GET | `/_aviso-no-site/{arquivo}` | `ArquivoDoPainel` |  |
| GET | `/` | função no arquivo de rotas |  |
| GET | `/como-trabalhamos` | função no arquivo de rotas |  |
| GET | `/privacidade` | função no arquivo de rotas |  |
| GET | `/guias/{resto?}` | função no arquivo de rotas |  |
| GET | `/trabalhos` | função no arquivo de rotas |  |
| GET | `/trabalhos/capturas/{arquivo}` | função no arquivo de rotas |  |
| GET | `/sitemap.xml` | função no arquivo de rotas |  |
| GET | `/llms.txt` | função no arquivo de rotas |  |
| POST | `/contato` | `ContactController` `store()` | limite 10,1 |
| POST | `/csp-relato` | `CspRelatoController` | limite 60,1,csp |
| GET | `/captcha/desafio` | função no arquivo de rotas | limite 30,1 |
| GET | `/storage/{path}` | função no arquivo de rotas |  |
| PUT | `/storage/{path}` | função no arquivo de rotas |  |
