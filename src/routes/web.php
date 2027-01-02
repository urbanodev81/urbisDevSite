<?php

use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Blog\LeitoresController;
use App\Http\Controllers\Blog\LinkedinController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Painel\ComentarioController;
use App\Http\Controllers\Painel\LeitoresDoBlogController;
use App\Http\Controllers\CspRelatoController;
use App\Http\Controllers\DemoDadosController;
use App\Http\Controllers\DemoIaController;
use App\Http\Controllers\DemoLeadController;
use App\Http\Controllers\Painel\AuditoriaController;
use App\Http\Controllers\Painel\AvisoDoSiteController;
use App\Http\Controllers\Painel\BlogPreviaController;
use App\Http\Controllers\Painel\TextoController;
use App\Http\Controllers\Painel\ImagensController;
use App\Http\Controllers\Painel\ContatoController;
use App\Http\Controllers\Painel\ConfiguracaoController;
use App\Http\Controllers\Painel\FinanceiroController;
use App\Http\Controllers\Painel\LancamentoController;
use App\Http\Controllers\Painel\PerguntaController;
use App\Http\Controllers\Painel\ServicoController;
use App\Http\Controllers\Painel\PainelController;
use App\Http\Controllers\Painel\UsuarioController;
use App\Http\Controllers\ProfileController;
use App\Support\Captcha\Altcha;
use App\Support\PaginasPublicas;
use App\Support\PergunteAosDados;
use App\Support\Portfolio;
use UrbanoDev\Blog\Blog;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    // Quem chega pelo botão "quero com os meus dados" de uma demonstração
    // encontra o recado começado. A frase sai do config, pelo slug: o que vem
    // no endereço só ESCOLHE qual, nunca vira texto na página.
    $demo = config('demonstracoes.'.preg_replace('/[^a-z0-9-]/', '', (string) request()->query('demo')));

    // O mesmo vale para quem chega de um texto do blog: o slug só escolhe um
    // texto da lista. `?guia=` é o nome antigo (até 03/11/2026), ainda aceito.
    $slugTexto = request()->query('texto', request()->query('guia'));
    $texto = app(Blog::class)->achar(preg_replace('/[^a-z0-9-]/', '', is_string($slugTexto) ? $slugTexto : ''));

    return view('welcome', [
        'demos' => config('demonstracoes'),
        'trabalhos' => app(Portfolio::class)->paraHome(),
        // Só os vídeos com "destaque" no Sócrates (19/12/2026); sem nenhum, a seção não existe.
        'videos' => app(Portfolio::class)->videosParaHome(),
        // O mesmo slug vai escondido no formulário: o painel mostra de onde o
        // contato veio (04/11/2026, bloco 2 da 246).
        'deDemo' => is_array($demo) ? preg_replace('/[^a-z0-9-]/', '', (string) request()->query('demo')) : null,
        'deTexto' => $texto?->slug,
        'recadoDaDemo' => match (true) {
            is_array($demo) => 'Vi '.$demo['assunto'].' no site e quero algo parecido com os dados do meu negócio. ',
            $texto !== null => 'Li o texto "'.$texto->titulo.'" no blog e quero conversar sobre o meu caso. ',
            default => '',
        },
    ]);
})->name('site.home');

// As páginas têm nome `site.*` desde 09/11/2026: é por ele que o contador de
// visitas (urbanodev/visitas, config/visitas.php) sabe o que é página do site.
// Página pública nova sem `site.` no nome não é contada.
Route::get('/como-trabalhamos', fn () => view('como-trabalhamos'))->name('site.como-trabalhamos');
Route::get('/privacidade', fn () => view('privacidade'))->name('site.privacidade');

// "Guias" virou "Blog" em 03/11/2026 (pendência 247). Link antigo, de busca ou
// já compartilhado, cai no mesmo lugar do endereço novo, com 301 e a query junto.
Route::get('/guias/{resto?}', function (?string $resto = null) {
    $query = request()->getQueryString();

    return redirect('/blog'.($resto === null ? '' : '/'.$resto).($query ? '?'.$query : ''), 301);
})->where('resto', '[a-z0-9/-]+');

/*
 * Trabalhos: o que a casa já fez, por categoria. A lista vem do Sócrates
 * (`App\Support\Portfolio`), que decide o que aparece e com que nome. Sem
 * nenhum trabalho marcado lá — ou sem `PORTFOLIO_URL` — a página não existe.
 */
Route::get('/trabalhos', function (Portfolio $portfolio) {
    abort_unless($portfolio->temItens(), 404);

    return view('trabalhos', ['categorias' => $portfolio->porCategoria(), 'videos' => $portfolio->videos()]);
})->name('site.trabalhos');

// A cópia local das capturas. O nome é o que o Sócrates gerou (20 caracteres
// ao acaso) e muda a cada troca de imagem: pode ficar guardado para sempre.
Route::get('/trabalhos/capturas/{arquivo}', function (string $arquivo) {
    $caminho = Portfolio::caminhoDaCaptura($arquivo);
    abort_unless($caminho !== null && Storage::disk('local')->exists($caminho), 404);

    return Storage::disk('local')->response($caminho, null, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('arquivo', '[a-z0-9]{20}\\.(png|jpg|jpeg|webp)');

// SEO e GEO (18/10/2026): a lista vem de `App\Support\PaginasPublicas`.
Route::get('/sitemap.xml', fn (PaginasPublicas $paginas) => response()
    ->view('seo.sitemap', ['paginas' => array_keys($paginas->todas()), 'datas' => $paginas->ultimasMudancas()])
    ->header('Content-Type', 'application/xml; charset=UTF-8'))->name('site.sitemap');

// Para assistentes de IA (a convenção de llmstxt.org): quem é a casa, o que
// faz e onde está cada coisa, em texto corrido. Mesmo conteúdo do JSON-LD do
// `partials/seo`. Os trabalhos (18/12/2026, F5 do em-voo da vitrine) são os
// mesmos de /trabalhos: nome e endereço do cliente só com a autorização dele.
Route::get('/llms.txt', fn (PaginasPublicas $paginas, Portfolio $portfolio) => response()
    ->view('seo.llms', ['paginas' => $paginas->todas(), 'trabalhos' => $portfolio->porCategoria(), 'videos' => $portfolio->videos()])
    ->header('Content-Type', 'text/plain; charset=UTF-8'))->name('site.llms');

// `throttle` não é sobre o duplo clique (isso é assunto do
// ContactController, que descarta recado idêntico): é o teto para quem
// resolver martelar o único POST do site. 10 por minuto por IP passa longe
// de qualquer uso humano e ainda assim é um teto.
/*
 * Demonstrações: painéis e páginas de exemplo, com dado inventado, para o
 * visitante mexer. A lista e o que cada uma é moram em
 * `config/demonstracoes.php`; slug que não está lá (ou que ainda não está
 * pronta) responde 404 — o endereço nunca escolhe um arquivo de view.
 */
Route::get('/demonstracoes', fn () => view('demonstracoes.index', ['demos' => config('demonstracoes')]))->name('site.demonstracoes');
Route::get('/demonstracoes/{slug}', function (string $slug) {
    $demo = config('demonstracoes.'.$slug);

    abort_unless(is_array($demo) && ($demo['pronta'] ?? false) && view()->exists('demonstracoes.'.$slug), 404);

    return view('demonstracoes.'.$slug, [
        'slug' => $slug,
        'demo' => $demo,
        // Demonstração atrás do formulário de lead: a sessão diz se este
        // visitante já passou por ele (`DemoLeadController`).
        'liberada' => ! ($demo['pede_contato'] ?? false) || in_array($slug, (array) session('demos_liberadas', []), true),
        // Só a demonstração de IA mostra a tabela que manda ao modelo.
        'dados' => $slug === PergunteAosDados::DEMO ? PergunteAosDados::dados() : null,
    ]);
})->where('slug', '[a-z0-9-]+')->name('site.demonstracao');

// Dado público para as demonstrações (20/10/2026): CEP, CNPJ e feriados, pelo
// servidor e com cache (`App\Support\DadosPublicos`). Antes da rota `{slug}`
// não precisa: o padrão dela não aceita barra. Balde próprio no throttle, para
// quem digita CEP não gastar o teto do formulário de contato.
Route::middleware('throttle:30,1,dados')->prefix('/demonstracoes/dados')->group(function () {
    Route::get('/cep/{cep}', [DemoDadosController::class, 'cep'])->where('cep', '[0-9]{8}');
    Route::get('/cnpj/{cnpj}', [DemoDadosController::class, 'cnpj'])->where('cnpj', '[0-9]{14}');
    Route::get('/feriados', [DemoDadosController::class, 'feriados']);
});

// O formulário que libera uma demonstração com `pede_contato`. Mesmo teto do
// contato: é POST público que manda e-mail.
Route::post('/demonstracoes/{slug}/liberar', [DemoLeadController::class, 'store'])
    ->where('slug', '[a-z0-9-]+')
    ->middleware('throttle:10,1');

// Abre a central de chamados, que roda em outro endereço, para quem já passou
// pela ficha nesta sessão. Sem `site.` no nome: é passagem, não página.
Route::get('/demonstracoes/chamados/entrar', [DemoLeadController::class, 'entrarNosChamados'])
    ->middleware('throttle:6,1,demo-chamados')
    ->name('demonstracao.chamados.entrar');

// A pergunta da demonstração de IA. Cada uma vira chamada de modelo no
// Sócrates, que tem os tetos de verdade (por pessoa e por dia); este aqui é só
// contra o martelo.
Route::post('/demonstracoes/pergunte/perguntar', [DemoIaController::class, 'perguntar'])
    ->middleware('throttle:10,1');

Route::post('/contato', [ContactController::class, 'store'])->middleware('throttle:10,1');

// Leitores do blog (04/11/2026, bloco 3b da 246). Moram aqui e não no pacote
// porque usam banco; as views entram pelos `encaixes` de config/blog.php.
// Cada uma com balde próprio de throttle (o terceiro argumento).
Route::prefix('/blog')->where(['slug' => '[a-z0-9-]+'])->group(function () {
    Route::post('/{slug}/lido', [LeitoresController::class, 'lido'])->middleware('throttle:60,1,blog-lido');
    Route::post('/{slug}/ajudou', [LeitoresController::class, 'ajudou'])->middleware('throttle:20,1,blog-voto');
    Route::post('/{slug}/comentarios', [LeitoresController::class, 'comentar'])->middleware('throttle:5,1,blog-comentario');
    Route::get('/entrar/linkedin', [LinkedinController::class, 'entrar'])->middleware('throttle:10,1,blog-linkedin');
    Route::get('/entrar/linkedin/retorno', [LinkedinController::class, 'retorno'])->middleware('throttle:10,1,blog-linkedin');
    Route::post('/entrar/linkedin/sair', [LinkedinController::class, 'sair']);
});

// Relatos da CSP em report-only (pendência 136). Quem manda é o navegador,
// sem sessão nem token: daí sair do CSRF. O `csp` no fim do throttle dá a
// esta rota um balde próprio — sem ele, uma página com cinco violações
// gastaria o teto do formulário de contato (PADROES § piso, item 10).
Route::post('/csp-relato', CspRelatoController::class)
    ->withoutMiddleware(ValidateCsrfToken::class)
    ->middleware('throttle:60,1,csp');

// O desafio do captcha (Altcha auto-hospedado, 29/09/2026). Público e sem
// sessão: é pedido pelo formulário antes de existir qualquer coisa. O
// `throttle` existe porque emitir desafio custa hash NOSSO e nada do cliente.
// `no-store` porque o desafio é de uso único: resposta guardada em cache
// reapresenta um desafio já queimado e o visitante leva uma recusa injusta.
Route::get('/captcha/desafio', fn (Altcha $captcha) => response()
    ->json($captcha->criarDesafio())
    ->header('Cache-Control', 'no-store, private'))
    ->middleware('throttle:30,1');

/*
|--------------------------------------------------------------------------
| Painel (03/11/2026, pendência 246)
|--------------------------------------------------------------------------
|
| Tudo sob `/painel`, em Inertia; o site público acima continua Blade e não
| depende do banco. Login, 2º fator e senha moram em `routes/auth.php`, com o
| mesmo prefixo. O 2º fator é obrigatório para TODA conta
| (`ExigirSegundoFator` + `User::exigeDoisFatores`): sem ele confirmado, toda
| tela do painel leva ao Perfil.
|
| ⚠️ `ver` × `gerenciar`: a de leitura abre a tela, a de escrita muda o dado.
| O menu esconde o que a pessoa não pode abrir, mas quem decide é o `can:`
| de cada rota (PermissoesPorRotaTest).
*/
Route::middleware('auth')->prefix('painel')->group(function () {
    Route::get('/', [PainelController::class, 'index'])->name('painel.inicio');

    // Contatos (04/11/2026, bloco 2): quem escreveu ou abriu uma demonstração.
    Route::middleware('can:leads.ver')->name('painel.')->group(function () {
        Route::get('contatos', [ContatoController::class, 'index'])->name('contatos.index');
        Route::get('contatos/{contato}', [ContatoController::class, 'show'])->name('contatos.show');
    });
    Route::middleware('can:leads.gerenciar')->name('painel.')->group(function () {
        Route::put('contatos/{contato}', [ContatoController::class, 'update'])->name('contatos.update');
        Route::delete('contatos/{contato}', [ContatoController::class, 'destroy'])->name('contatos.destroy');
        Route::patch('contatos/{contato}/restaurar', [ContatoController::class, 'restaurar'])->name('contatos.restaurar');
        Route::get('contatos/{contato}/exportar', [ContatoController::class, 'exportar'])
            ->middleware('throttle:20,1,exportar-titular')->name('contatos.exportar');
    });

    // Prévia de texto agendado (04/11/2026): lê o futuro com a cara do site.
    Route::get('blog/previa/{slug}', BlogPreviaController::class)
        ->middleware('can:blog.gerenciar')->where('slug', '[a-z0-9-]+')->name('painel.blog.previa');

    // Blog no banco (04/11/2026, bloco 3a): escrever, agendar, arquivar.
    Route::middleware('can:blog.gerenciar')->prefix('blog')->name('painel.blog.textos.')->group(function () {
        Route::get('textos', [TextoController::class, 'index'])->name('index');
        Route::get('textos/novo', [TextoController::class, 'create'])->name('create');
        Route::post('textos', [TextoController::class, 'store'])->name('store');
        Route::get('textos/{texto}', [TextoController::class, 'edit'])->name('edit');
        Route::put('textos/{texto}', [TextoController::class, 'update'])->name('update');
        Route::delete('textos/{texto}', [TextoController::class, 'destroy'])->name('destroy');
        Route::patch('textos/{texto}/restaurar', [TextoController::class, 'restaurar'])->name('restaurar');
        Route::get('textos/{texto}/previa', [BlogPreviaController::class, 'doBanco'])->name('previa');
    });

    // Imagens (255, 07/11/2026): o pacote urbanodev/midia trata, guarda e
    // registra o uso. Envio pelo pacote (`painel.midia.enviar`); a lista é a do
    // site, que junta as ilustrações dos guias. Gate `midia.usar` = blog OU site.
    Route::name('painel.')->group(fn () => \UrbanoDev\Midia\Midia::rotas());
    Route::get('imagens', [ImagensController::class, 'index'])->middleware('can:midia.usar')->name('painel.imagens');

    // Leitores (04/11/2026, bloco 3b): moderar comentários e ver o que foi lido.
    // Visitas do site (09/11/2026, pendência 263), pelo pacote urbanodev/visitas.
    Route::get('visitas', \App\Http\Controllers\Painel\VisitasController::class)
        ->middleware('can:visitas.ver')->name('painel.visitas');

    Route::middleware('can:blog.gerenciar')->prefix('blog')->name('painel.blog.')->group(function () {
        Route::get('comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
        Route::put('comentarios/{comentario}', [ComentarioController::class, 'update'])->name('comentarios.update');
        Route::delete('comentarios/{comentario}', [ComentarioController::class, 'destroy'])->name('comentarios.destroy');
        Route::patch('comentarios/{comentario}/restaurar', [ComentarioController::class, 'restaurar'])->name('comentarios.restaurar');
        Route::get('leitores', LeitoresDoBlogController::class)->name('leitores.index');
    });

    Route::get('usuarios', [UsuarioController::class, 'index'])
        ->middleware('can:usuarios.ver')->name('painel.usuarios.index');
    Route::middleware('can:usuarios.gerenciar')->name('painel.')->group(function () {
        Route::get('usuarios/criar/novo', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        Route::patch('usuarios/{usuario}/restaurar', [UsuarioController::class, 'restaurar'])
            ->whereUuid('usuario')->name('usuarios.restaurar');
        Route::delete('usuarios/{usuario}/dois-fatores', [UsuarioController::class, 'desligarSegundoFator'])
            ->middleware('throttle:6,1,desligar-2fa')->name('usuarios.dois-fatores.desligar');
    });

    // Financeiro (26/11/2026): vencimentos e histórico de pagamentos. Só o
    // administrador. Nada se apaga: arquivar e estornar.
    Route::middleware('can:financeiro.gerenciar')->prefix('financeiro')->name('painel.financeiro.')->group(function () {
        Route::get('/', [FinanceiroController::class, 'index'])->name('index');
        Route::post('/', [FinanceiroController::class, 'store'])->name('store');
        Route::put('{compromisso}', [FinanceiroController::class, 'update'])->whereNumber('compromisso')->name('update');
        Route::post('{compromisso}/arquivar', [FinanceiroController::class, 'arquivar'])->whereNumber('compromisso')->name('arquivar');
        Route::post('{compromisso}/reativar', [FinanceiroController::class, 'reativar'])->whereNumber('compromisso')->name('reativar');
        Route::post('{compromisso}/pagamentos', [FinanceiroController::class, 'pagar'])->whereNumber('compromisso')->name('pagar');
        Route::post('{compromisso}/pagamentos/{pagamento}/estornar', [FinanceiroController::class, 'estornar'])
            ->whereNumber(['compromisso', 'pagamento'])->name('estornar');
    });

    // Configuração do site (bloco 4a, 06/11/2026). Só o administrador.
    Route::middleware('can:configuracoes.gerenciar')->prefix('site')->name('painel.configuracoes.')->group(function () {
        Route::get('configuracoes', [ConfiguracaoController::class, 'edit'])->name('edit');
        Route::put('configuracoes', [ConfiguracaoController::class, 'update'])->name('update');
        Route::post('configuracoes/imagem/{chave}', [ConfiguracaoController::class, 'imagem'])
            ->middleware('throttle:20,1')->name('imagem');
    });

    // Serviços de "O que fazemos" (bloco 4b, 06/11/2026). Mesma permissão.
    Route::middleware('can:configuracoes.gerenciar')->prefix('site')->name('painel.servicos.')->group(function () {
        Route::get('servicos', [ServicoController::class, 'index'])->name('index');
        Route::post('servicos', [ServicoController::class, 'store'])->name('store');
        Route::put('servicos/{servico}', [ServicoController::class, 'update'])->whereNumber('servico')->name('update');
        Route::delete('servicos/{servico}', [ServicoController::class, 'destroy'])->whereNumber('servico')->name('destroy');
        Route::post('servicos/{servico}/mover', [ServicoController::class, 'mover'])->whereNumber('servico')->name('mover');
    });

    // Banner de lançamentos (bloco 4c, 06/11/2026). Mesma permissão. A imagem
    // sobe no próprio formulário: o Vue manda POST com `_method=PUT` ao editar,
    // porque o PHP não lê multipart em PUT.
    Route::middleware('can:configuracoes.gerenciar')->prefix('site')->name('painel.lancamentos.')->group(function () {
        Route::get('lancamentos', [LancamentoController::class, 'index'])->name('index');
        Route::post('lancamentos', [LancamentoController::class, 'store'])->middleware('throttle:20,1')->name('store');
        Route::put('lancamentos/{lancamento}', [LancamentoController::class, 'update'])->whereNumber('lancamento')
            ->middleware('throttle:20,1')->name('update');
        Route::delete('lancamentos/{lancamento}', [LancamentoController::class, 'destroy'])->whereNumber('lancamento')->name('destroy');
        Route::post('lancamentos/{lancamento}/mover', [LancamentoController::class, 'mover'])->whereNumber('lancamento')->name('mover');
    });

    // Avisos que abrem para o visitante (293, 01/01/2027). Mesma permissão.
    // Arquivar, não excluir. POST e não PUT ao editar: leva arquivo (multipart).
    Route::middleware('can:configuracoes.gerenciar')->prefix('site/avisos')->name('painel.avisos-do-site.')->group(function () {
        Route::get('/', [AvisoDoSiteController::class, 'index'])->name('index');
        Route::post('/', [AvisoDoSiteController::class, 'store'])->middleware('throttle:20,1')->name('store');
        Route::post('{aviso}', [AvisoDoSiteController::class, 'update'])->whereUuid('aviso')->middleware('throttle:20,1')->name('update');
        Route::patch('{aviso}/alternar', [AvisoDoSiteController::class, 'alternar'])->whereUuid('aviso')->name('alternar');
        Route::delete('{aviso}', [AvisoDoSiteController::class, 'destroy'])->whereUuid('aviso')->name('destroy');
        Route::post('{aviso}/restaurar', [AvisoDoSiteController::class, 'restore'])->whereUuid('aviso')->name('restore');
    });

    // Perguntas de "Como trabalhamos" (bloco 4d, 08/11/2026). Mesma permissão.
    Route::middleware('can:configuracoes.gerenciar')->prefix('site')->name('painel.perguntas.')->group(function () {
        Route::get('perguntas', [PerguntaController::class, 'index'])->name('index');
        Route::post('perguntas', [PerguntaController::class, 'store'])->name('store');
        Route::put('perguntas/{pergunta}', [PerguntaController::class, 'update'])->whereNumber('pergunta')->name('update');
        Route::delete('perguntas/{pergunta}', [PerguntaController::class, 'destroy'])->whereNumber('pergunta')->name('destroy');
        Route::post('perguntas/{pergunta}/mover', [PerguntaController::class, 'mover'])->whereNumber('pergunta')->name('mover');
    });

    Route::get('auditoria', AuditoriaController::class)
        ->middleware('can:auditoria.ver')->name('painel.auditoria.index');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('perfil', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
