# Como funciona por dentro

## 1. A regra que organiza tudo

**O site público não depende do banco.** Se o Postgres cair, as páginas continuam abrindo e
o formulário continua entregando o contato por e-mail. `SitePublicoSemBancoTest` derruba a
conexão e pede cada página: consulta nova numa página pública quebra esse teste, e é para
quebrar.

Como se consegue isso: todo conteúdo editável passa por uma classe de `app/Support` que
guarda cópia em cache e tem um texto de reserva.

```
view → ServicosDoSite::lista() → cache → banco → (banco fora) → PADRAO, no código
```

## 2. São duas aplicações em uma

| | Site público | Painel |
|---|---|---|
| Endereço | `/` | `/painel` |
| Feito com | Blade, CSS e JavaScript puros, sem build | Inertia e Vue, com build |
| Pasta | `src/resources/views`, `src/public` | `src/resources/js` |
| Entrada | Livre | Senha, captcha e segundo fator obrigatório |

Toda página pública estende `layouts/site.blade.php`, que traz cabeçalho, rodapé, tema,
acessibilidade e busca. As cores existem num lugar só, `partials/tokens.blade.php`; as do
painel são geradas a partir dele.

## 3. De onde vem cada conteúdo

| Conteúdo | Onde se edita | Quem lê |
|---|---|---|
| Textos da página inicial, contato, redes | Painel, Configurações | `ConfiguracaoDoSite` |
| O que fazemos | Painel, Serviços | `ServicosDoSite` |
| Banner de lançamentos | Painel, Lançamentos | `LancamentosDoSite` |
| Aviso que abre numa janela | Painel, Avisos (ou `php artisan aviso-no-site:gravar`) | `AvisosDoSite` |
| Perguntas | Painel, Perguntas | `PerguntasDoSite` |
| Blog | Painel, Blog | Pacote `urbanodev/blog` |
| **Trabalhos e vídeos** | **No Sócrates**, projeto, guia Portfólio | `Portfolio` |
| Demonstrações | No código, `config/demonstracoes.php` | — |

Trabalhos ficam em cache por 30 minutos: mudou lá, demora isso para aparecer aqui.

## 4. O contato

```
formulário → captcha → CaixaDeContatos grava → e-mail para a casa
                                             → aviso ao Sócrates, que vira cartão
```

Se a gravação falhar, segue só o e-mail. Se o e-mail falhar, o painel marca "aviso não
saiu". O cartão do Sócrates não leva e-mail nem telefone.

## 5. Segurança que afeta quem escreve página

O servidor só deixa rodar script que traz o código da requisição. Todo `<script>` escrito na
página precisa de `nonce="{{ $cspNonce ?? '' }}"`, e **nenhum** `onclick=` funciona: use
`addEventListener`. Violações ficam em `storage/logs/csp-*.log`.

## 6. Visitas, blog e financeiro

- **Visitas**: pacote `urbanodev/visitas`, sem cookie e sem guardar IP. Só conta rota com nome
  `site.*` ou `blog.*`.
- **Comentários do blog** nascem pendentes e alguém aprova.
- **Financeiro**: contas da casa, com aviso antes do vencimento. Nada se apaga: arquiva-se ou
  estorna-se.

## 7. O que roda sozinho

O contêiner `scheduler` entrega avisos ao Sócrates a cada minuto, avisa vencimentos às 08:00
e apaga contatos com mais de 24 meses às 03:40.

## 8. Com IA e sem IA

Só uma demonstração ("pergunte aos dados") usa IA, e some da lista sem `DEMO_IA_TOKEN`. Há
também uma consulta ao painel pelo Claude (`urbisdev:mcp`), só leitura e só por SSH. Tudo o
que ela mostra está nas telas do painel.
