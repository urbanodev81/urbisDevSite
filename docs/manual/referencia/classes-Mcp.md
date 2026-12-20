# Classes: Mcp

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

8 classes. Índice geral em [README.md](README.md).

Pastas: [app/Mcp/Servers](#appmcpservers) · [app/Mcp/Tools](#appmcptools)

## app/Mcp/Servers

### PainelServer

`PainelServer.php:29` · estende `Server`

Servidor MCP do painel do site (18/12/2026, F6). Só leitura: cada ferramenta responde com a mesma permissão da tela correspondente, e quem não a tem nem vê a ferramenta. Por que existe, por que só local e por que aqui e não pelo Sócrates: CLAUDE.md, § "O MCP do painel".

- Usada por: `routes/ai.php`
- Testes: `McpDoPainelTest`

## app/Mcp/Tools

### BlogComentariosTool

`BlogComentariosTool.php:23` · estende `FerramentaDoPainel`

A tela Blog › Comentários, com o mesmo filtro e a mesma ordem.

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`

### BlogTextosTool

`BlogTextosTool.php:23` · estende `FerramentaDoPainel`

A tela Blog › Textos (só os do banco; os .md ainda não importados ficam fora).

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`

### ContatoDetalheTool

`ContatoDetalheTool.php:24` · estende `FerramentaDoPainel`

O detalhe de um contato (a tela Contatos › contato), arquivado ou não.

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`

### ContatosListarTool

`ContatosListarTool.php:25` · estende `FerramentaDoPainel`

A caixa de contatos do painel (Contatos), com o mesmo filtro e a mesma ordem da tela.

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`

### FerramentaDoPainel

`FerramentaDoPainel.php:23` · classe abstrata · estende `Tool`

Base das ferramentas do painel: cada uma diz qual permissão da tela ela exige. Sem a permissão (ou com a conta desativada), a ferramenta não aparece na lista, e quem chamar assim mesmo recebe erro.

- Métodos: `shouldRegister()`, `handle()`
- Usada por: `BlogComentariosTool`, `BlogTextosTool`, `ContatoDetalheTool`, `ContatosListarTool`, `SiteConteudoTool`, `VisitasTool`

### SiteConteudoTool

`SiteConteudoTool.php:32` · estende `FerramentaDoPainel`

O que está no site: as telas Site › Serviços, Site › Lançamentos (banner) e Site › Perguntas, com as linhas ocultas marcadas, mais os Trabalhos que vêm do Sócrates (o mesmo cache que a home usa).

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`

### VisitasTool

`VisitasTool.php:23` · estende `FerramentaDoPainel`

O mesmo relatório da tela Visitas (`VisitasDoSite::paraOPainel`).

- Métodos: `schema()`
- Usada por: `PainelServer`
- Testes: `McpDoPainelTest`
