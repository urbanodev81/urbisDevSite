# Classes: Blog

> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.

3 classes. Índice geral em [README.md](README.md).

## app/Blog

### FonteDoBanco

`FonteDoBanco.php:19` · implementa `Fonte`

Os textos escritos no painel (bloco 3a da 246). Vem antes da fonte de arquivos em `config/blog.php`: o mesmo slug nas duas fica com o banco. Se o banco cair, o pacote registra no log e segue com os `.md`. As páginas públicas não dependem do banco para ficar de pé.

- Métodos: `ler()`
- Usada por: `config/blog.php`

### Leitores

`Leitores.php:25`

Contagem de leitura do blog (bloco 3b da 246, 04/11/2026). Feita aqui, sem script de terceiro: o navegador manda um `sendBeacon` quando a página abre, e o servidor soma 1 no agregado do dia. Não guarda IP, sessão nem aparelho. Robô quase nunca roda JS; o que roda e se anuncia no User-Agent é descartado aqui. A sessão (que o site já tem) evita que o mesmo leitor conte duas vezes o mesmo texto.

- `comentariosAprovados()`: Comentários aprovados do texto, do mais antigo ao mais novo (conversa se lê de cima para baixo). Null com o banco fora: a página mostra o texto e esconde o bloco, em vez de cair.
- `maisLidos()`: Os mais lidos ainda publicados, em `$dias` dias. Guardado 10 minutos: a lista pública não precisa ser ao vivo, e o banco não é consultado a cada visita da página do blog.
- Outros métodos: `ehRobo()`, `registrarLeitura()`
- Usada por: `LeitoresController`
- Testes: `LeitoresDoBlogTest`

### SaneadorDeTexto

`SaneadorDeTexto.php:27`

O corpo dos textos do blog (bloco 3a da 246, 04/11/2026).

- `limpar()`: Para gravar: lista branca + as regras que a lista sozinha não expressa.
- `paraLeitura()`: Para mostrar: o cartão de vídeo vira o iframe sem cookie; imagem carrega quando chega perto.
- Usada por: `ImportarTextosDoBlog`, `Texto`, `TextoController`, `database/migrations/2026_11_05_100000_cria_textos_do_blog.php`
- Testes: `BlogNoBancoTest`
