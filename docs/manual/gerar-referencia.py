#!/usr/bin/env python3
"""Gera a referência de código de um repositório Laravel, sem IA e sem internet.

    python3 docs/manual/gerar-referencia.py             # escreve docs/manual/referencia/
    python3 docs/manual/gerar-referencia.py --conferir  # só diz se está em dia (sai 1 se não)

O que sai, em `docs/manual/referencia/`:
    README.md       índice, números e o que está sem comentário
    classes-*.md    cada classe: o que faz, métodos, rotas, tabela, quem usa, testes
    telas.md        páginas e componentes Vue, views Blade, e quem abre cada uma
    variaveis.md    variáveis de ambiente lidas pelos `config/`
    banco.md        tabelas, colunas e ligações          (precisa do contêiner)
    rotas.md        todas as rotas e quem atende         (precisa do contêiner)
    comandos.md     comandos artisan e tarefas agendadas (precisa do contêiner)

A descrição vem do COMENTÁRIO logo acima da classe ou do método. Para melhorar a
referência, escreva o comentário no código e rode de novo; nunca edite a saída.

As três partes marcadas são lidas do próprio Laravel, no contêiner do projeto
(nada é gravado no banco). Sem contêiner, elas ficam como estavam e o script avisa.
Se o seu contêiner tem outro nome: REFERENCIA_CONTEINER=nome python3 ...

Este arquivo é IGUAL em todos os repositórios; a origem é
`sistemas/socrates/docs/manual/gerar-referencia.py`. Mudou lá, copie para os outros.
"""
import collections, json, os, re, subprocess, sys

RAIZ = subprocess.run(['git', '-C', os.path.dirname(os.path.abspath(__file__)), 'rev-parse', '--show-toplevel'],
                      capture_output=True, text=True, check=True).stdout.strip()
APP = 'src/' if os.path.exists(f'{RAIZ}/src/artisan') else ''     # o urbisdev mora em src/
SAIDA = f'{RAIZ}/docs/manual/referencia'
SEGREDO = re.compile(r'KEY|SECRET|TOKEN|PASS|SENHA|CHAVE|HMAC|DSN|CREDENTIAL', re.I)

COLETOR = r'''<?php
ob_start();
require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\{Route, Schema, DB, Artisan};
$s = ['rotas' => [], 'tabelas' => [], 'comandos' => [], 'agenda' => [], 'modelos' => [], 'pendentes' => [], 'erros' => []];
foreach (Route::getRoutes() as $r) {
    $s['rotas'][] = ['dominio' => $r->getDomain(), 'metodos' => array_values(array_diff($r->methods(), ['HEAD'])),
        'uri' => $r->uri(), 'nome' => $r->getName(), 'acao' => $r->getActionName(),
        'meio' => array_values(array_map(fn ($m) => is_string($m) ? $m : 'Closure', $r->gatherMiddleware()))];
}
foreach (Artisan::all() as $n => $c) {
    if (! str_starts_with(get_class($c), 'App\\')) continue;
    $s['comandos'][] = ['nome' => $n, 'uso' => $c->getSynopsis(), 'faz' => $c->getDescription(), 'classe' => get_class($c)];
}
try {
    foreach (app(Illuminate\Console\Scheduling\Schedule::class)->events() as $e) {
        $cmd = $e instanceof Illuminate\Console\Scheduling\CallbackEvent ? $e->getSummaryForDisplay() : preg_replace("/^.*artisan'? /", '', (string) $e->command);
        $s['agenda'][] = ['quando' => $e->expression, 'fuso' => is_string($e->timezone) ? $e->timezone : (string) ($e->timezone?->getName() ?? ''), 'faz' => $cmd,
            'descricao' => (string) $e->description, 'ambientes' => $e->environments];
    }
} catch (Throwable $t) { $s['erros'][] = 'agenda: '.$t->getMessage(); }
try {
    foreach (Schema::getTables() as $t) {
        if (($t['schema'] ?? 'public') !== 'public' && ($t['schema'] ?? 'main') !== 'main') continue;
        $n = $t['name'];
        if ($n === 'spatial_ref_sys') continue;
        $s['tabelas'][$n] = ['comentario' => $t['comment'] ?? null,
            'colunas' => array_map(fn ($c) => ['nome' => $c['name'], 'tipo' => $c['type'], 'nulo' => $c['nullable'], 'padrao' => $c['default'], 'nota' => $c['comment'] ?? null], Schema::getColumns($n)),
            'fk' => array_map(fn ($f) => ['colunas' => $f['columns'], 'tabela' => $f['foreign_table'], 'apagar' => $f['on_delete']], Schema::getForeignKeys($n)),
            'unicos' => array_values(array_map(fn ($i) => $i['columns'], array_filter(Schema::getIndexes($n), fn ($i) => $i['unique'] && ! $i['primary'])))];
    }
    $feitas = DB::table('migrations')->pluck('migration')->all();
    foreach (app('migrator')->getMigrationFiles(array_merge(app('migrator')->paths(), [database_path('migrations')])) as $n => $f) {
        if (! in_array($n, $feitas, true)) $s['pendentes'][] = $n;
    }
} catch (Throwable $t) { $s['erros'][] = 'banco: '.$t->getMessage(); $s['tabelas'] = []; }
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path(), FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    if ($f->getExtension() !== 'php' || ! str_contains($f->getPathname(), '/Models/')) continue;
    $cls = 'App'.str_replace('/', '\\', substr($f->getPathname(), strlen(app_path()), -4));
    try {
        if (class_exists($cls) && is_subclass_of($cls, Illuminate\Database\Eloquent\Model::class) && ! (new ReflectionClass($cls))->isAbstract()) $s['modelos'][$cls] = (new $cls)->getTable();
    } catch (Throwable $t) { $s['erros'][] = "model $cls: ".$t->getMessage(); }
}
ob_end_clean();
echo json_encode($s, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
'''


# ---------------------------------------------------------------- leitura

def ler(p):
    with open(p, encoding='utf8', errors='replace') as f:
        return f.read()


def versionados():
    fs = subprocess.run(['git', '-C', RAIZ, 'ls-files', '-co', '--exclude-standard'], capture_output=True, text=True).stdout.splitlines()
    return sorted(f for f in fs if os.path.isfile(f'{RAIZ}/{f}'))


def sem_texto(src):
    """O mesmo PHP com strings e comentários em branco: as posições não mudam."""
    padrao = re.compile(r"/\*.*?\*/|//[^\n]*|\#(?!\[)[^\n]*|'(?:\\.|[^'\\])*'|\"(?:\\.|[^\"\\])*\"|<<<\s*['\"]?(\w+)['\"]?\n.*?\n\s*\1\b", re.S)
    return padrao.sub(lambda m: re.sub(r'[^\n]', ' ', m.group(0)), src)


def limpar(doc):
    """Primeiro parágrafo de um bloco /** */, sem marcação de phpdoc."""
    linhas = [re.sub(r'^\s*\*? ?', '', l).rstrip() for l in re.sub(r'^/\*+|\*+/$', '', doc.strip()).split('\n')]
    pars = [[]]
    for l in linhas:
        if l.strip().startswith('@'):
            break
        if l.strip():
            pars[-1].append(l.strip())
        elif pars[-1]:
            pars.append([])
    pars = [' '.join(p) for p in pars if p]
    t = pars[0] if pars else ''
    # primeira linha curta costuma ser só o título; a explicação vem no parágrafo seguinte
    if len(t) < 70 and len(pars) > 1 and not re.match(r'[-*#|`\d]', pars[1]):
        t = t.rstrip('.:') + '. ' + pars[1]
    t = re.sub(r'\{@(?:see|link) ([^}]*)\}', r'`\1`', t)
    # `<` só precisa de escape fora de `código`
    return '`'.join(x if i % 2 else x.replace('<', '&lt;') for i, x in enumerate(t.split('`')))


def frase(t, teto=220):
    if len(t) <= teto:
        return t
    corte = t[:teto]
    p = max(corte.rfind('. '), corte.rfind('; '))
    return corte[:p + 1] if p > 60 else corte[:corte.rfind(' ')] + '…'


def comentario_antes(src, limpo, pos):
    """O /** */ que encosta na declaração (deixa passar atributos #[...])."""
    antes = src[:pos].rstrip()
    while antes.endswith(']'):
        i = limpo.rfind('#[', 0, len(antes))
        if i < 0:
            break
        antes = src[:i].rstrip()
    if antes.endswith('*/'):
        i = antes.rfind('/**')
        if i >= 0 and '*/' not in antes[i:-2]:
            return limpar(antes[i:])
    return ''


def fim_do_bloco(limpo, abre):
    n = 0
    for m in re.compile(r'[{}]').finditer(limpo, abre):
        n += 1 if m.group() == '{' else -1
        if n == 0:
            return m.start()
    return len(limpo)


CLASSE = re.compile(r'^[ \t]*((?:(?:abstract|final|readonly)\s+)*)(class|interface|trait|enum)\s+(\w+)([^{;]*)\{', re.M)
METODO = re.compile(r'((?:(?:public|protected|private|static|abstract|final)\s+)+)function\s+&?(\w+)\s*\(')


def classes_de(arq):
    src = ler(f'{RAIZ}/{arq}')
    limpo = sem_texto(src)
    ns = re.search(r'^\s*namespace\s+([\w\\]+)\s*;', limpo, re.M)
    ns = ns.group(1) if ns else ''
    usa = {}
    for m in re.finditer(r'^use\s+(?!function|const)([^;(]+);', limpo, re.M):
        t = m.group(1)
        g = re.match(r'(.*)\{(.*)\}\s*$', t, re.S)
        for p in ([g.group(1) + x.strip() for x in g.group(2).split(',') if x.strip()] if g else [t]):
            a = re.split(r'\s+as\s+', p.strip())
            usa[a[-1].split('\\')[-1]] = a[0].lstrip('\\')
    saida = []
    for m in CLASSE.finditer(limpo):
        ini, fim = m.end() - 1, fim_do_bloco(limpo, m.end() - 1)
        corpo, corpo_limpo = src[ini:fim], limpo[ini:fim]
        metodos = []
        for k in METODO.finditer(corpo_limpo):
            if corpo_limpo.count('{', 0, k.start()) - corpo_limpo.count('}', 0, k.start()) != 1:
                continue
            if 'private' in k.group(1) or 'protected' in k.group(1):
                continue
            metodos.append((k.group(2), comentario_antes(corpo, corpo_limpo, k.start()), k.end()))
        ext = re.search(r'extends\s+([\w\\, ]+?)(?:\s+implements|\s*$)', m.group(4).strip())
        imp = re.search(r'implements\s+([\w\\, \n]+)', m.group(4))
        saida.append(dict(arq=arq, linha=limpo.count('\n', 0, m.start(2)) + 1, ns=ns, nome=m.group(3), tipo=m.group(2),
                          fqcn=(ns + '\\' if ns else '') + m.group(3), abstrata='abstract' in m.group(1),
                          estende=ext.group(1).strip() if ext else '', implementa=re.sub(r'\s+', ' ', imp.group(1)).strip() if imp else '',
                          doc=comentario_antes(src, limpo, m.start() + len(m.group(0)) - len(m.group(0).lstrip())),
                          metodos=metodos, corpo=corpo, limpo=corpo_limpo, usa=usa))
    return saida, usa, limpo, ns


def corpo_do_metodo(c, nome):
    for n, _, pos in c['metodos']:
        if n == nome:
            a = c['limpo'].find('{', pos)
            return c['corpo'][a:fim_do_bloco(c['limpo'], a)] if a >= 0 else ''
    return ''


def coletar():
    """Roda o COLETOR dentro do contêiner do projeto; None quando não dá."""
    nome = os.environ.get('REFERENCIA_CONTEINER')
    if not nome:
        try:
            ativos = subprocess.run(['docker', 'ps', '--format', '{{.Names}}'], capture_output=True, text=True, timeout=20).stdout.split()
        except (OSError, subprocess.TimeoutExpired):
            return None, 'o docker não respondeu'
        for n in ativos:
            if not re.search(r'laravel\.test|-site$|-app$', n):
                continue
            mont = subprocess.run(['docker', 'inspect', '-f', '{{range .Mounts}}{{.Source}}\n{{end}}', n], capture_output=True, text=True).stdout.split('\n')
            if any(x.rstrip('/').endswith((RAIZ + '/' + APP).rstrip('/')) for x in mont if x):
                nome = n
                break
    if nome:
        cmd = ['docker', 'exec', '-i', '-u', '1000:1000', nome, 'php']
    else:
        imagem = os.environ.get('REFERENCIA_IMAGEM', 'sail-8.5/app:latest')
        cmd = ['docker', 'run', '--rm', '-i', '--entrypoint', 'php', '--network', 'urbanodev', '-u', f'{os.getuid()}:{os.getgid()}',
               '-e', 'HOME=/tmp', '-v', f'{RAIZ}/{APP}:/var/www/html', '-w', '/var/www/html', imagem]
    try:
        r = subprocess.run(cmd, input=COLETOR, capture_output=True, text=True, timeout=240)
    except (OSError, subprocess.TimeoutExpired) as e:
        return None, str(e)
    try:
        d = json.loads(r.stdout[r.stdout.index('{"rotas"'):])
    except ValueError:
        return None, (r.stderr or r.stdout).strip()[:400] or 'sem resposta do contêiner'
    if isinstance(d['tabelas'], list):
        d['tabelas'] = {}
    if isinstance(d['modelos'], list):
        d['modelos'] = {}
    return d, '; '.join(d['erros'])


# ---------------------------------------------------------------- escrita

AVISO = '> Gerado por `docs/manual/gerar-referencia.py`. Não edite: mude o comentário no código e rode de novo.\n'


def curto(fq):
    return fq.split('\\')[-1]


def ancora(t):
    return re.sub(r'[^\w\- ]', '', t.lower()).replace(' ', '-')


def celula(t):
    return t.replace('|', '\\|')


def lista(itens, teto):
    itens = list(itens)
    return ', '.join(itens[:teto]) + (f' e mais {len(itens) - teto}' if len(itens) > teto else '')


def gerar():
    fs = versionados()
    php_app = [f for f in fs if f.startswith(f'{APP}app/') and f.endswith('.php')]
    php_teste = [f for f in fs if f.startswith(f'{APP}tests/') and f.endswith('.php')]
    outros = [f for f in fs if f.endswith('.php') and re.match(rf'{APP}(routes|config|database|bootstrap)/', f)]
    todas, quem, testes = [], collections.defaultdict(set), collections.defaultdict(set)
    arquivos = {}
    for f in php_app:
        cs, usa, limpo, ns = classes_de(f)
        todas += cs
        arquivos[f] = (usa, limpo, ns, cs)
    por_fq = {c['fqcn']: c for c in todas}
    irmas = collections.defaultdict(list)
    for c in todas:
        irmas[c['ns']].append(c)
    for f, (usa, limpo, ns, cs) in arquivos.items():
        dono = curto(f[:-4].replace('/', '\\'))
        for alias, fq in usa.items():
            if fq in por_fq and len(re.findall(rf'\b{alias}\b', limpo)) > 1:
                quem[fq].add(dono)
        proprias = {c['fqcn'] for c in cs}
        for c in irmas[ns]:
            if c['fqcn'] not in proprias and re.search(rf'(?<![\\\w$>]){c["nome"]}\b', limpo):
                quem[c['fqcn']].add(dono)
    for f in outros + php_teste:
        src = ler(f'{RAIZ}/{f}')
        alvo = testes if f in set(php_teste) else quem
        for fq in set(re.findall(r'App\\[\w\\]+', src)):
            if fq in por_fq:
                alvo[fq].add(os.path.basename(f)[:-4] if alvo is testes else f[len(APP):])

    dados, erro = coletar()
    rotas_de = collections.defaultdict(list)
    if dados:
        for r in dados['rotas']:
            cls, _, met = r['acao'].partition('@')
            rotas_de[cls].append((met, r))
    ctrl_tela = collections.defaultdict(set)
    for c in todas:
        for t in re.findall(r"(?:Inertia::render|inertia|view|->view|markdown|->markdown|View::make)\(\s*(?:view:\s*|markdown:\s*)?'([\w./\-]+)'", c['corpo']):
            ctrl_tela[t].add(c['nome'])
        for t in re.findall(r"(?:view|markdown|html|text):\s*'([\w./\-]+)'", c['corpo']):
            ctrl_tela[t].add(c['nome'])

    saida = {}
    # ---- classes, um arquivo por pasta de primeiro nível (Http vira dois: controllers e o resto)
    grupos = collections.defaultdict(list)
    for c in todas:
        p = c['arq'][len(APP) + 4:].split('/')
        if len(p) == 1:
            g = 'raiz'
        elif p[0] == 'Http' and len(p) > 2:
            g = f'Http-{p[1]}'
        else:
            g = p[0]
        grupos[g].append(c)
    muito = len(todas) > 250
    for g, cs in sorted(grupos.items()):
        L = [f'# Classes: {g.replace("-", "/")}', '', AVISO, f'{len(cs)} classe{"s" if len(cs) > 1 else ""}. Índice geral em [README.md](README.md).', '']
        por_pasta = collections.defaultdict(list)
        for c in cs:
            por_pasta[os.path.dirname(c['arq'])].append(c)
        if len(por_pasta) > 1:
            L += ['Pastas: ' + ' · '.join(f'[{p[len(APP):]}](#{ancora(p[len(APP):])})' for p in sorted(por_pasta)), '']
        for pasta in sorted(por_pasta):
            L += [f'## {pasta[len(APP):]}', '']
            for c in sorted(por_pasta[pasta], key=lambda c: c['nome'].lower()):
                tipo = {'class': 'classe abstrata' if c['abstrata'] else '', 'interface': 'interface', 'trait': 'trait', 'enum': 'enum'}[c['tipo']]
                cab = [f"`{os.path.basename(c['arq'])}:{c['linha']}`"]
                if tipo:
                    cab.append(tipo)
                if c['estende'] and curto(c['estende']) not in ('Controller', 'Model', 'FormRequest', 'Command', 'ServiceProvider', 'Mailable', 'Notification'):
                    cab.append(f"estende `{curto(c['estende'])}`")
                if c['implementa'] and c['implementa'] not in ('ShouldQueue',):
                    cab.append('implementa ' + ', '.join(f'`{curto(x.strip())}`' for x in c['implementa'].split(',') if x.strip()))
                if 'ShouldQueue' in c['implementa']:
                    cab.append('roda na fila')
                L += [f"### {c['nome']}", '', ' · '.join(cab), '']
                if c['doc']:
                    L += [frase(c['doc'], 420), '']
                F = []
                if c['tipo'] == 'enum':
                    casos = re.findall(r'^\s*case\s+(\w+)(?:\s*=\s*([^;]+))?;', c['corpo'], re.M)
                    if casos:
                        F.append('Valores: ' + lista([f'`{a}`' + (f' = `{b.strip()}`' if b else '') for a, b in casos], 30))
                sig = re.search(r"\$signature\s*=\s*(['\"])(.*?)(?<!\\)\1", c['corpo'], re.S)
                if sig:
                    F.append(f"Comando: `php artisan {re.sub(r'\s+', ' ', sig.group(2)).strip()}`")
                if dados and c['fqcn'] in dados['modelos']:
                    t = dados['modelos'][c['fqcn']]
                    F.append(f'Tabela: [`{t}`](banco.md#{ancora(t)})')
                rel = re.findall(r'function\s+(\w+)\s*\([^)]*\)[^{]*\{\s*return\s+\$this\s*->(hasMany|hasOne|belongsTo|belongsToMany|morphMany|morphTo|morphOne|hasManyThrough|hasOneThrough|morphToMany)\(\s*(?:([\w\\]+)::class)?', c['corpo'])
                if rel:
                    F.append('Ligações: ' + lista([f'`{a}()` {b}' + (f' `{curto(d)}`' if d else '') for a, b, d in rel], 14))
                feitos = {a for a, _, _ in rel}
                atende_rota = {m for m, _ in rotas_de.get(c['fqcn'], [])}
                if any(n == 'rules' for n, _, _ in c['metodos']):
                    campos = list(dict.fromkeys(re.findall(r"^\s*'([\w.*]+)'\s*=>", corpo_do_metodo(c, 'rules'), re.M)))
                    if campos:
                        F.append('Campos validados: ' + lista([f'`{x}`' for x in campos], 25))
                        feitos.add('rules')
                rs = rotas_de.get(c['fqcn'], [])
                if rs:
                    F.append('Rotas: ' + lista([f"`{'/'.join(r['metodos'])} /{r['uri'].lstrip('/')}`" + (f' → `{m}()`' if m and m != '__invoke' else '') for m, r in rs], 12))
                ms = [(n, d) for n, d, _ in c['metodos'] if n not in feitos and n not in ('__construct', 'authorize', 'messages', 'attributes', 'envelope', 'content', 'attachments', 'via') and not (n == '__invoke' and rs and not [1 for x in c['metodos'] if x[0] == n and x[1]])]
                com = [(n, d) for n, d in ms if d]
                sem = [n for n, d in ms if not d and n not in atende_rota]
                for n, d in com:
                    F.append(f'`{n}()`: {frase(d, 200)}')
                if sem:
                    F.append(('Outros métodos: ' if com else 'Métodos: ') + lista([f'`{n}()`' for n in sem], 30))
                q = sorted(x for x in quem[c['fqcn']] if x != c['nome'])
                if q and not rs:
                    F.append('Usada por: ' + lista([f'`{x}`' for x in q], 6))
                if testes[c['fqcn']]:
                    F.append('Testes: ' + lista([f'`{x}`' for x in sorted(testes[c['fqcn']])], 4))
                L += [f'- {x}' for x in F] + ([''] if F else [])
        saida[f'classes-{g}.md'] = '\n'.join(L).rstrip() + '\n'

    # ---- telas
    def primeiro_comentario(src):
        m = re.match(r'\s*(?:<\?php\s*)?\{\{--(.*?)--\}\}', src, re.S) or re.match(r'\s*<!--(.*?)-->', src, re.S)
        if not m:
            m = re.search(r'<script[^>]*>\s*(?:import[^\n]*\n\s*)*(/\*\*?.*?\*/)', src, re.S)
        if not m:
            l = re.search(r'<script[^>]*>\s*(?:import[^\n]*\n\s*)*((?://[^\n]*\n\s*)+)', src)
            if l:
                return limpar('\n'.join(re.sub(r'^\s*//\s?', '', x) for x in l.group(1).strip().split('\n')))
        return limpar(m.group(1)) if m else ''

    def descreve(f):
        c = primeiro_comentario(fontes[f])
        if c:
            return c
        t = re.search(r'<Head\s+title="([^"]+)"', fontes[f]) or re.search(r'<(?:PageHeader|CabecalhoDePagina|Cabecalho\w*|AppLayout|PainelLayout)[^>]*\s(?:title|titulo)="([^"]+)"', fontes[f])
        return f'(título: {t.group(1)})' if t else ''
    vues = [f for f in fs if f.startswith(f'{APP}resources/js/') and f.endswith('.vue')]
    blades = [f for f in fs if f.startswith(f'{APP}resources/views/') and f.endswith('.blade.php')]
    fontes = {f: ler(f'{RAIZ}/{f}') for f in vues + blades}
    L = ['# Telas', '', AVISO]
    paginas = [f for f in vues if '/Pages/' in f]
    comps = [f for f in vues if '/Pages/' not in f]
    usos = collections.Counter()
    for f, s in fontes.items():
        for m in set(re.findall(r"from\s+['\"]([^'\"]+\.vue)['\"]", s) + re.findall(r"import\(\s*['\"]([^'\"]+\.vue)['\"]", s)):
            usos[os.path.basename(m)] += 1
    if paginas:
        L += ['## Páginas Vue', '', 'Coluna "Aberta por": a classe que chama `Inertia::render`.', '', '| Página | O que mostra | Aberta por |', '|---|---|---|']
        for f in paginas:
            n = f.split('/Pages/', 1)[1][:-4]
            por = ctrl_tela.get(n, set())
            if not por and not usos.get(os.path.basename(f)) and not primeiro_comentario(fontes[f]):
                por = set()
            L.append(f"| `{n}` | {celula(frase(descreve(f)))} | {lista([f'`{x}`' for x in sorted(por)], 4) or ('parte de outra página' if usos.get(os.path.basename(f)) else '')} |")
        L.append('')
    if comps:
        L += ['## Componentes e layouts Vue', '', '| Arquivo | O que faz | Usado em |', '|---|---|---|']
        for f in sorted(comps, key=lambda f: (os.path.dirname(f), os.path.basename(f))):
            n = usos.get(os.path.basename(f), 0)
            L.append(f"| `{f[len(APP) + 13:]}` | {celula(frase(descreve(f)))} | {n or '—'} |")
        L.append('')
    if blades:
        L += ['## Views Blade', '', '| View | O que é | Aberta por |', '|---|---|---|']
        for f in blades:
            n = f[len(APP) + 16:-10].replace('/', '.')
            L.append(f"| `{n}` | {celula(frase(descreve(f)))} | {lista([f'`{x}`' for x in sorted(ctrl_tela.get(n, set()))], 4)} |")
    saida['telas.md'] = '\n'.join(L).rstrip() + '\n'

    # ---- variáveis de ambiente
    exemplo = ler(f'{RAIZ}/{APP}.env.example') if os.path.exists(f'{RAIZ}/{APP}.env.example') else ''
    tem = set(re.findall(r'^#?\s*([A-Z][A-Z0-9_]+)=', exemplo, re.M))
    env = collections.defaultdict(list)
    for f in fs:
        if f.endswith('.php') and re.match(rf'{APP}(config|app|bootstrap|routes)/', f):
            for m in re.finditer(r"\benv\(\s*'([A-Z][A-Z0-9_]+)'\s*(?:,\s*((?:[^()]|\([^()]*\))*?))?\)", ler(f'{RAIZ}/{f}')):
                env[m.group(1)].append((f[len(APP):], (m.group(2) or '').strip()))
    L = ['# Variáveis de ambiente', '', AVISO, 'Só o nome, onde é lida e o valor padrão no código. **O valor de verdade mora no `.env`, que nunca entra no git.** '
         'Coluna "No exemplo": se aparece no `.env.example`.', '', '| Variável | Lida em | Padrão | No exemplo |', '|---|---|---|---|']
    for n in sorted(env):
        arqs = sorted({a for a, _ in env[n]})
        pad = re.sub(r'\s+', ' ', env[n][0][1]).replace('|', '\\|')
        pad = '(não mostrado)' if pad and SEGREDO.search(n) and pad not in ("''", 'null', 'false', 'true') else (f'`{pad[:60]}`' if pad else '')
        L.append(f"| `{n}` | {lista([f'`{a}`' for a in arqs], 3)} | {pad} | {'sim' if n in tem else 'não'} |")
    saida['variaveis.md'] = '\n'.join(L) + '\n'

    # ---- banco, rotas e comandos (do Laravel vivo)
    mig = [f for f in fs if re.match(rf'{APP}database/migrations/.*\.php$', f)]
    pac = f'{RAIZ}/{APP}vendor/urbanodev'
    mig_pac = []
    if os.path.isdir(pac):
        for p in sorted(os.listdir(pac)):
            for d, _, ns_ in os.walk(f'{pac}/{p}/database'):
                mig_pac += [(p, f'{d}/{x}') for x in sorted(ns_) if x.endswith('.php')]
    sobras = []
    if dados and dados['tabelas']:
        modelo = collections.defaultdict(list)
        for k, t in dados['modelos'].items():
            modelo[t].append(curto(k))
        texto_mig = [(f, ler(f'{RAIZ}/{f}')) for f in mig]
        origem = {}
        for t in dados['tabelas']:
            citam = [f for f, s in texto_mig if re.search(rf"['\"]{re.escape(t)}['\"]", s)]
            criam = [f for f, s in texto_mig if re.search(rf"create\(\s*['\"]{re.escape(t)}['\"]", s)]
            if citam:
                origem[t] = (criam or citam)[0], len(citam)
            else:
                p = next((p for p, f in mig_pac if t in ler(f)), None)
                if p:
                    origem[t] = f'pacote urbanodev/{p}', 1
        # nomes que vêm de config (permission.table_names) não aparecem na migration
        nos_config = ' '.join(ler(f'{RAIZ}/{f}') for f in fs if re.match(rf'{APP}config/.*\.php$', f))
        fixas = {t for t in dados['tabelas'] if f"'{t}'" in nos_config} | {'migrations', 'roles', 'permissions', 'model_has_roles', 'model_has_permissions', 'role_has_permissions', 'health_check_result_history_items'}
        sobras = sorted(t for t in dados['tabelas'] if t not in origem and t not in fixas)
        uteis = {t: d for t, d in dados['tabelas'].items() if t not in sobras}
        chega = collections.defaultdict(set)
        for t, d in uteis.items():
            for k in d['fk']:
                chega[k['tabela']].add(t)
        L = ['# Banco de dados', '', AVISO, f'{len(uteis)} tabelas, lidas do banco local depois das migrations. `?` = aceita vazio.', '']
        if len(uteis) > 8:
            principais = sorted(chega, key=lambda t: (-len(chega[t]), t))[:8]
            L += ['**Tabelas que seguram o resto** (quantas apontam para elas): ' + ', '.join(f'[`{t}`](#{ancora(t)}) ({len(chega[t])})' for t in principais if t in uteis), '']
        L += ['Índice: ' + ' · '.join(f'[{t}](#{ancora(t)})' for t in sorted(uteis)), '']
        for t in sorted(uteis):
            d = uteis[t]
            L += [f'## {t}', '']
            cab = []
            if modelo.get(t):
                cab.append('Model: ' + ', '.join(f'`{x}`' for x in sorted(modelo[t])))
            if t in origem:
                cab.append(f'Nasce em: `{os.path.basename(origem[t][0]) if "/" in origem[t][0] and not origem[t][0].startswith("pacote") else origem[t][0]}`' + (f', mudada em mais {origem[t][1] - 1}' if origem[t][1] > 1 else ''))
            if chega.get(t):
                cab.append('Apontam para ela: ' + lista([f'`{x}`' for x in sorted(chega[t])], 12))
            if cab:
                L += ['  \n'.join(cab), '']
            fk = {k['colunas'][0]: k for k in d['fk'] if len(k['colunas']) == 1}
            L += ['| Coluna | Tipo | Padrão | Liga com | Nota |', '|---|---|---|---|---|']
            for c in d['colunas']:
                k = fk.get(c['nome'])
                pad = '' if c['padrao'] is None or 'nextval' in str(c['padrao']) else f"`{re.sub(r'::[a-z ]+(\(\d+\))?', '', str(c['padrao']))[:40]}`"
                ap = {'cascade': ' (apaga junto)', 'set null': ' (vira vazio)', 'restrict': ' (impede apagar)'}.get((k or {}).get('apagar') or '', '')
                tipo = c['tipo'].replace('character varying', 'varchar').replace('timestamp(0) without time zone', 'timestamp').replace('timestamp(0) with time zone', 'timestamptz')
                L.append(f"| `{c['nome']}`{' ?' if c['nulo'] else ''} | {tipo} | {pad} | {(f'`{k["tabela"]}`' + ap) if k else ''} | {(c['nota'] or '').replace('|', '/')} |")
            if d['unicos']:
                L += ['', 'Não repete: ' + ', '.join('`' + ' + '.join(u) + '`' for u in d['unicos'])]
            L.append('')
        saida['banco.md'] = '\n'.join(L).rstrip() + '\n'
    if dados:
        proprio = [r for r in dados['rotas'] if not re.match(r'(_inertia|_ignition|_debugbar|_boost|telescope|horizon/api|livewire|sanctum)', r['uri'])]
        L = ['# Rotas', '', AVISO, f'{len(proprio)} rotas. "Proteção" lista só o que muda o acesso (login, permissão, limite, assinatura).', '']
        bl = collections.defaultdict(list)
        for r in proprio:
            topo = r['uri'].strip('/').split('/')[0] or '(raiz)'
            topo = '(raiz)' if topo.startswith('{') else topo
            bl[(r['dominio'] or '', topo)].append(r)
        miudo = collections.defaultdict(list)
        for (dom, topo), rs in list(bl.items()):
            if len(rs) < 3:
                miudo[dom] += rs
                del bl[(dom, topo)]
        for dom, rs in miudo.items():
            bl[(dom, 'demais endereços')] = rs
        abrev = [('Authenticate:sanctum', 'login (token)'), ('Authenticate', 'login'), ('EnsureEmailIsVerified', 'e-mail confirmado'), ('ValidateSignature', 'link assinado'), ('RedirectIfAuthenticated', 'só visitante'), ('RequirePassword', 'senha de novo')]
        mudos = {'web', 'api', 'SubstituteBindings', 'HandleInertiaRequests', 'StartSession'}
        for (dom, topo), rs in sorted(bl.items(), key=lambda x: (x[0][0], x[0][1] == 'demais endereços', x[0][1])):
            L += [f"## {(dom + ' / ') if dom else ''}{topo}", '', '| Método | Endereço | Atende | Proteção |', '|---|---|---|---|']
            for r in rs:
                prot = []
                for m in r['meio']:
                    b, _, arg = m.partition(':')
                    b = curto(b)
                    if b in mudos:
                        continue
                    if b in ('Authorize', 'can', 'PermissionMiddleware', 'permission', 'RoleMiddleware', 'role'):
                        prot.append(f'`{arg}`')
                    elif b in ('ThrottleRequests', 'throttle', 'ThrottleRequestsWithRedis'):
                        prot.append(f'limite {arg}')
                    else:
                        prot.append(next((v for k, v in abrev if k == b + (':' + arg if arg == 'sanctum' else '')), {'auth': 'login', 'auth:sanctum': 'login (token)', 'verified': 'e-mail confirmado', 'signed': 'link assinado', 'guest': 'só visitante'}.get(m, f'`{b}`')))
                cls, _, met = r['acao'].partition('@')
                atende = 'função no arquivo de rotas' if 'Closure' in r['acao'] else f"`{curto(cls)}`" + (f' `{met}()`' if met and met != '__invoke' else '')
                L.append(f"| {'/'.join(r['metodos'])} | `/{r['uri'].lstrip('/')}` | {atende} | {', '.join(dict.fromkeys(prot)).replace('|', ' ou ')} |")
            L.append('')
        saida['rotas.md'] = '\n'.join(L).rstrip() + '\n'
        L = ['# Comandos e tarefas agendadas', '', AVISO, '## Comandos artisan próprios', '', '| Comando | O que faz | Classe |', '|---|---|---|']
        for c in sorted(dados['comandos'], key=lambda c: c['nome']):
            L.append(f"| `{c['uso'].replace('|', '/')}` | {(c['faz'] or '').replace('|', '/')} | `{curto(c['classe'])}` |")
        L += ['', '## Agenda', '', 'Quem roda é o contêiner `scheduler`. Horário em formato cron: minuto, hora, dia, mês, dia da semana.', '', '| Quando | Fuso | O que roda | Só em |', '|---|---|---|---|']
        for a in sorted(dados['agenda'], key=lambda a: (a['quando'], a['faz'])):
            L.append(f"| `{a['quando']}` | {a['fuso']} | {('`' + a['faz'].replace('|', '/') + '`') if a['faz'] else ''}{(' ' + a['descricao']) if a['descricao'] and a['descricao'] != a['faz'] else ''} | {', '.join(a['ambientes'] or [])} |")
        saida['comandos.md'] = '\n'.join(L).rstrip() + '\n'

    # ---- índice
    com = [c for c in todas if c['doc']]
    falta = sorted((c for c in todas if not c['doc'] and c['tipo'] != 'enum'), key=lambda c: (-len(quem[c['fqcn']]), c['fqcn']))
    cj = json.loads(ler(f'{RAIZ}/{APP}composer.json'))
    lock = {p['name']: p['version'] for p in json.loads(ler(f'{RAIZ}/{APP}composer.lock'))['packages']} if os.path.exists(f'{RAIZ}/{APP}composer.lock') else {}
    L = ['# Referência do código', '', AVISO, 'Para entender como as peças se juntam, leia antes [`../01-como-funciona.md`](../01-como-funciona.md).', '',
         '## Números', '', '| | |', '|---|---|', f"| Laravel | {lock.get('laravel/framework', '?')} |", f"| PHP exigido | {cj['require'].get('php', '?')} |",
         f'| Classes em `{APP}app/` | {len(todas)} ({round(100 * len(com) / max(1, len(todas)))}% com comentário) |', f'| Páginas e componentes Vue | {len(vues)} |', f'| Views Blade | {len(blades)} |',
         f'| Migrations | {len(mig)} |', f'| Arquivos de teste | {len([f for f in php_teste if f.endswith("Test.php")])} |']
    if dados:
        L += [f"| Rotas | {len(proprio)} |"]
    L += ['', '## Arquivos', '', '| Arquivo | O que tem |', '|---|---|']
    for g, cs in sorted(grupos.items()):
        L.append(f"| [classes-{g}.md](classes-{g}.md) | {len(cs)} classe{'s' if len(cs) > 1 else ''} de `app/{'' if g == 'raiz' else g.replace('-', '/')}` |")
    for n, d in (('telas.md', 'Páginas, componentes e views, e quem abre cada uma'), ('banco.md', 'Tabelas, colunas e ligações'), ('rotas.md', 'Endereços, quem atende e a proteção'),
                 ('comandos.md', 'Comandos artisan e agenda'), ('variaveis.md', 'Variáveis do `.env`')):
        if n in saida or os.path.exists(f'{SAIDA}/{n}'):
            L.append(f'| [{n}]({n}) | {d} |')
    nossos = {k: v for k, v in {**cj['require'], **cj.get('require-dev', {})}.items() if k.startswith('urbanodev/')}
    if nossos:
        L += ['', '## Pacotes da casa', '', 'Código compartilhado entre os sistemas. A fonte fica em `~/dev/UrbanoDev/pacotes/<nome>`, cada um com README.', ''] + [f'- `{k}` {lock.get(k, v)}' for k, v in sorted(nossos.items())]
    if falta:
        L += ['', '## Sem comentário no código', '', f'{len(falta)} classes não dizem para que servem. As mais usadas primeiro, que são as que mais valem um comentário:', '', '| Classe | Usada em | Arquivo |', '|---|---|---|']
        L += [f"| `{c['nome']}` | {len(quem[c['fqcn']])} | `{c['arq']}` |" for c in falta[:25]]
    saida['README.md'] = '\n'.join(L) + '\n'
    return saida, dados, erro, sobras


def sem_linha(t):
    return re.sub(r'\.php:\d+', '.php', t)


def main():
    saida, dados, erro, sobras = gerar()
    if not dados:
        print(f'AVISO: sem o contêiner, rotas, banco e comandos não foram atualizados ({erro}).')
    else:
        if erro:
            print('AVISO:', erro)
        if dados['pendentes']:
            print(f"AVISO: {len(dados['pendentes'])} migration(s) não rodaram no banco local; rode `php artisan migrate` e gere de novo: {', '.join(dados['pendentes'][:5])}")
        if sobras:
            print(f"AVISO: {len(sobras)} tabela(s) do banco local sem migration neste código (ficaram de fora): {', '.join(sobras[:12])}")
    velhos = set(os.listdir(SAIDA)) if os.path.isdir(SAIDA) else set()
    if not dados:
        velhos -= {'rotas.md', 'banco.md', 'comandos.md'}
    if '--conferir' in sys.argv:
        mudou = sorted(n for n, t in saida.items() if n not in velhos or sem_linha(ler(f'{SAIDA}/{n}')) != sem_linha(t)) + sorted(velhos - set(saida))
        print('Referência em dia.' if not mudou else 'Referência velha: ' + ', '.join(mudou) + '. Rode sem --conferir.')
        sys.exit(1 if mudou else 0)
    os.makedirs(SAIDA, exist_ok=True)
    for n in velhos - set(saida):
        os.remove(f'{SAIDA}/{n}')
    for n, t in saida.items():
        with open(f'{SAIDA}/{n}', 'w', encoding='utf8') as f:
            f.write(t)
    print(f'{len(saida)} arquivos em docs/manual/referencia/ ({sum(map(len, saida.values())) // 1024} KB).')


if __name__ == '__main__':
    main()
