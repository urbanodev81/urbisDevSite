# Classes: Enums

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

1 classe. Índice geral em [README.md](README.md).

## app/Enums

### StatusContato

`StatusContato.php:13` · enum

Em que pé está um contato do site (04/11/2026, bloco 2 da 246). Quatro estados e só: a caixa é uma fila de "quem ainda espera resposta", não um CRM. O funil de verdade, depois da proposta, mora no Sócrates.

- Valores: `Novo` = `'novo'`, `Respondido` = `'respondido'`, `Proposta` = `'proposta'`, `Descartado` = `'descartado'`
- `token()`: Token de cor do `Chip`. A cor nunca anda sozinha: o ícone vai junto.
- Outros métodos: `rotulo()`, `icone()`, `opcoes()`
- Usada por: `Contato`, `ContatoController`, `ContatosListarTool`
