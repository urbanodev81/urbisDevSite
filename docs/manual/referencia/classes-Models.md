# Classes: Models

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

16 classes. Índice geral em [README.md](README.md).

## app/Models

### AparelhoConfiavel

`AparelhoConfiavel.php:18`

Um aparelho em que a pessoa pediu para não digitar o código de novo. A linha pertence à pessoa (como `push_subscriptions`), e o recorte é o `user_id`, sempre escrito por quem consulta: ver `AparelhosConfiaveis`.

- Tabela: [`aparelhos_confiaveis`](banco.md#aparelhos_confiaveis)
- Ligações: `usuario()` belongsTo `User`
- `scopeVigente()`: Vencido não abre porta nem aparece na lista.
- Usada por: `AparelhosConfiaveis`, `ProfileController`
- Testes: `AparelhoConfiavelTest`

### Auditoria

`Auditoria.php:19`

Uma linha da trilha de alterações. Só nasce e é lida — **nunca é alterada nem apagada pela aplicação**. Trilha que a aplicação sabe editar não serve de trilha. O único caminho de saída daqui é o expurgo por retenção (`retencao:expurgar`), que respeita a coluna `nunca_expurgar` da política.

- Tabela: [`auditorias`](banco.md#auditorias)
- Ligações: `auditavel()` morphTo, `autor()` belongsTo `User`
- `tipoLegivel()`: "Show", "Integrante" — o nome curto, para a tela.
- Outros métodos: `nomeDoAutor()`
- Usada por: `Auditable`, `AuditoriaController`, `ExpurgarPorRetencao`, `PainelController`
- Testes: `AvisosDoSiteTest`, `BlogNoBancoTest`, `CaixaDoPainelTest`, `ConfiguracaoDoSiteTest` e mais 6

### AvisoDoSite

`AvisoDoSite.php:16` · estende `AvisoNoSite`

A trilha de auditoria dos avisos do site (293). Só isso: quem grava é sempre o `GravarAviso` do pacote, que cria o model DELE, e por isso estender com `Auditable` (como no Financeiro) não bastaria. O `AppServiceProvider` ouve os eventos do model do pacote e chama `auditar()`, que copia o estado para cá.

- Tabela: [`avisos_no_site`](banco.md#avisos_no_site)
- Métodos: `auditar()`
- Usada por: `AppServiceProvider`
- Testes: `AvisosDoSiteTest`

### BlogComentario

`BlogComentario.php:24`

Comentário num texto do blog (bloco 3b da 246, 04/11/2026). Todo comentário nasce `pendente` e só aparece no site depois de aprovado no painel (decisão dele). O e-mail NUNCA vai para a página: serve para a equipe responder em particular, se precisar. Quem entrou pelo LinkedIn ganha o selo "verificado pelo LinkedIn", mas passa pela mesma fila.

- Tabela: [`blog_comentarios`](banco.md#blog_comentarios)
- Ligações: `moderador()` belongsTo `User`
- `iniciais()`: "Maria Souza" → "MS". No lugar da foto, que fica no servidor do LinkedIn.
- Outros métodos: `scopeAprovados()`, `scopePendentes()`, `verificadoPeloLinkedin()`
- Usada por: `BlogComentariosTool`, `ComentarioController`, `ExpurgarPorRetencao`, `LeitoresController`, `LeitoresDoBlogController`, `PainelController`
- Testes: `LeitoresDoBlogTest`, `McpDoPainelTest`

### BlogVoto

`BlogVoto.php:10`

"Este texto ajudou?" (bloco 3b da 246). Anônimo: sim/não e, opcional, o que faltou.

- Tabela: [`blog_votos`](banco.md#blog_votos)
- Usada por: `ExpurgarPorRetencao`, `LeitoresController`, `LeitoresDoBlogController`
- Testes: `LeitoresDoBlogTest`

### Compromisso

`Compromisso.php:16` · estende `CompromissoDoPacote`

Uma coisa que vence (Financeiro, 26/11/2026). A regra (pagar, estornar, situação, nunca apagar) mora no pacote `urbanodev/financeiro`; aqui só entra a trilha de auditoria. As travas do aviso são gravadas direto na consulta e não vão para a trilha (mudam todo dia e não são alteração de ninguém).

- Tabela: [`compromissos`](banco.md#compromissos)
- Usada por: `FinanceiroController`, `PainelController`, `config/financeiro.php`
- Testes: `FinanceiroTest`

### Configuracao

`Configuracao.php:19`

Uma chave de configuração do site.

- Tabela: [`configuracoes`](banco.md#configuracoes)
- Métodos: `rotuloParaMidia()`
- Usada por: `ConfiguracaoDoSite`, `database/migrations/2026_11_07_100000_registra_imagens_antigas_no_pacote.php`
- Testes: `ConfiguracaoDoSiteTest`

### Contato

`Contato.php:24`

Um contato que chegou pelo site: o formulário da home ou a porta de uma demonstração (04/11/2026, bloco 2 da 246).

- Tabela: [`contatos`](banco.md#contatos)
- `diasEsperando()`: Há quantos dias está esperando. A fila ordena por isso: quem espera mais se perde primeiro.
- `emailFalhou()`: O e-mail de aviso saiu? Sem isso, o lead está guardado, mas ninguém foi avisado.
- Outros métodos: `scopeNovos()`, `origemLegivel()`
- Usada por: `CaixaDeContatos`, `ContatoController`, `ContatoDetalheTool`, `ContatosListarTool`, `DemoLeadController`, `ExpurgarPorRetencao` e mais 2
- Testes: `CaixaDoPainelTest`, `DemonstracaoDeChamadosTest`, `LeadNoBancoTest`, `McpDoPainelTest` e mais 1

### Lancamento

`Lancamento.php:20`

Um slide do banner de lançamentos (bloco 4c da 246, 06/11/2026).

- Tabela: [`lancamentos`](banco.md#lancamentos)
- Métodos: `rotuloParaMidia()`
- Usada por: `LancamentoController`, `LancamentosDoSite`, `SiteConteudoTool`, `database/migrations/2026_11_07_100000_registra_imagens_antigas_no_pacote.php`
- Testes: `ImagensAntigasNoPacoteTest`, `LancamentosDoSiteTest`

### PagamentoDeCompromisso

`PagamentoDeCompromisso.php:11` · estende `Pagamento`

Uma linha do histórico de pagamentos (pacote `urbanodev/financeiro`) com a trilha de auditoria.

- Tabela: [`compromisso_pagamentos`](banco.md#compromisso_pagamentos)
- Usada por: `FinanceiroController`, `config/financeiro.php`

### Pergunta

`Pergunta.php:18`

Uma pergunta de "Como trabalhamos" (bloco 4d da 246, 08/11/2026).

- Tabela: [`perguntas`](banco.md#perguntas)
- Usada por: `PerguntaController`, `PerguntasDoSite`, `SiteConteudoTool`
- Testes: `PerguntasDoSiteTest`

### PoliticaRetencao

`PoliticaRetencao.php:16`

Por quanto tempo cada coisa fica guardada (veio do molde, Duo). Em tabela e não em `config/` porque precisa ser publicável: o titular tem direito de saber o prazo. `nunca_expurgar` é coluna, não lista de nomes (lição do USI). As linhas nascem em `Database\Seeders\PoliticasDeRetencao`.

- Tabela: [`politicas_retencao`](banco.md#politicas_retencao)
- Usada por: `ExpurgarPorRetencao`, `database/seeders/PoliticasDeRetencao.php`
- Testes: `RetencaoEOutboxTest`

### Servico

`Servico.php:18`

Uma frente da seção "O que fazemos" (bloco 4b da 246, 06/11/2026).

- Tabela: [`servicos`](banco.md#servicos)
- Usada por: `ServicoController`, `ServicosDoSite`, `SiteConteudoTool`
- Testes: `McpDoPainelTest`, `ServicosDoSiteTest`

### SocratesOutbox

`SocratesOutbox.php:15`

Um fato que o site ainda não conseguiu contar ao Sócrates. Ver a migration `cria_outbox_do_socrates` e `App\Services\Socrates\OutboxDoSocrates`.

- Tabela: [`socrates_outbox`](banco.md#socrates_outbox)
- `newUniqueId()`: O `id` viaja como `Idempotency-Key`. v4: aleatório, sem a hora embutida.
- Usada por: `OutboxDoSocrates`
- Testes: `AvisoAoOperadorTest`, `FinanceiroTest`, `RetencaoEOutboxTest`

### Texto

`Texto.php:25`

Texto do blog escrito no painel (bloco 3a da 246, 04/11/2026). Vira o mesmo `Post` que um `.md` vira; quem lê é a `App\Blog\FonteDoBanco`.

- Tabela: [`textos`](banco.md#textos)
- `registrarMidias()`: Também usado pela migration que registrou as imagens de antes do pacote.
- `jaFoiPublicado()`: O endereço público já pode ter sido visto, lido e compartilhado: não muda mais.
- Outros métodos: `rotuloParaMidia()`, `situacao()`, `paraPost()`
- Usada por: `BlogPreviaController`, `BlogTextosTool`, `FonteDoBanco`, `ImagensController`, `ImportarTextosDoBlog`, `TextoController` e mais 1
- Testes: `BlogNoBancoTest`, `ImagensAntigasNoPacoteTest`, `SeoDoBlogTest`

### User

`User.php:30` · estende `Authenticatable`

Uma conta de acesso ao painel.

- Tabela: [`users`](banco.md#users)
- `doisFatoresAtivo()`: Segundo fator ativo. Só vale depois de CONFIRMADO: segredo sem confirmação é ativação em curso e não pode barrar o login.
- `exigeDoisFatores()`: TODA conta é obrigada a ter (middleware ExigirSegundoFator) — decisão dele em 03/11/2026: o painel do site fica na internet aberta, sem muro nem lista de IP, e o 2º fator é a porta.
- `perfilPrincipal()`: O nome do perfil principal, para a tela. Uma conta pode ter mais de um papel; a tela mostra o primeiro e a listagem mostra todos.
- Outros métodos: `administrador()`, `registrarAcesso()`, `scopeAtivos()`
- Usada por: `AparelhoConfiavel`, `AparelhosConfiaveis`, `AppServiceProvider`, `Auditoria`, `AuditoriaController`, `BlogComentario` e mais 10
- Testes: `AparelhoConfiavelTest`, `AvisoAoOperadorTest`, `AvisosDoSiteTest`, `BlogNoBancoTest` e mais 18
