{{--
    Fotos de um sistema que abrem grandes, cada uma com a sua explicação
    (31/12/2026). Serve a qualquer página: `$pasta` (endereço das fotos) e
    `$telas` = [arquivo => ['titulo', 'quem', 'resumo', 'alt', 'pontos' => [...]]].
    Espera `<arquivo>-claro.webp`, `-escuro.webp` e as reduzidas com `-p`.

    Sem JavaScript, a foto é um link para o arquivo grande e a explicação fica
    na página, em "Ver a explicação". A janela é um `<dialog>`: Esc fecha, o foco
    fica preso nela e volta para a foto; as setas trocam de tela. Clicar na foto
    grande amplia, e no celular ela já abre ampliada, para arrastar.
--}}
@once
<style>
    .gt { padding-block: 0; }
    .gt-lista { display: grid; gap: 32px 24px; margin: 0; padding: 0; list-style: none; }
    @media (min-width: 760px) { .gt-lista { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .gt-foto { position: relative; display: block; overflow: hidden; border: 1px solid var(--border); border-radius: var(--r-card); cursor: zoom-in; }
    .gt-foto:hover { border-color: var(--accent); }
    .gt-foto:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
    .gt-foto img { display: block; width: 100%; height: auto; }
    .gt-foto span { position: absolute; right: 10px; bottom: 10px; padding: 6px 12px; border: 1px solid var(--border-input); border-radius: 999px; background: var(--surface-raised); color: var(--fg); font-size: .85rem; font-weight: 600; }
    .gt-lista h3 { margin: 14px 0 4px; font-size: 1.15rem; }
    .gt-quem { font-size: .85rem; font-weight: 600; color: var(--fg-subtle); }
    .gt-resumo { font-size: .98rem; line-height: 1.6; color: var(--fg-muted); }
    .gt-explica { margin-top: 6px; color: var(--fg-muted); line-height: 1.6; }
    .gt-explica summary { min-height: 44px; display: inline-flex; align-items: center; cursor: pointer; text-decoration: underline; text-underline-offset: 3px; }
    .gt-explica ul, .gt-texto ul { margin: 0; padding-left: 20px; display: grid; gap: 10px; }
    .gt-js .gt-explica { display: none; }
    html.claro .gt-escuro, html:not(.claro) .gt-claro { display: none !important; }

    .gt-janela { width: min(1500px, calc(100vw - 32px)); max-width: none; height: calc(100dvh - 32px); max-height: none; margin: auto; padding: 0; border: 1px solid var(--border); border-radius: var(--r-card); background: var(--surface); color: var(--fg); }
    .gt-janela[open] { display: grid; grid-template: auto minmax(0, 1fr) / minmax(0, 1fr) 360px; }
    .gt-janela::backdrop { background: rgb(0 0 0 / .75); }
    .gt-barra { grid-column: 1 / -1; display: flex; align-items: center; gap: 8px; padding: 8px 8px 8px 20px; border-bottom: 1px solid var(--border); }
    .gt-barra h2 { flex: 1; min-width: 0; font-size: 1.15rem; line-height: 1.3; }
    .gt-barra button { min-width: 44px; min-height: 44px; padding: 0 12px; border: 1px solid var(--border-input); border-radius: var(--r-btn); background: var(--bg); color: var(--fg); font: inherit; cursor: pointer; }
    .gt-barra button:focus-visible, .gt-palco:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
    .gt-palco { overflow: auto; background: var(--bg); overscroll-behavior: contain; cursor: zoom-in; }
    .gt-palco img { display: block; width: 100%; height: auto; }
    .gt-palco.gt-ampliada { cursor: zoom-out; }
    .gt-palco.gt-ampliada img { width: 1920px; max-width: none; }
    .gt-texto { overflow: auto; padding: 20px; border-left: 1px solid var(--border); line-height: 1.6; }
    .gt-texto .gt-resumo { margin: 4px 0 16px; }
    .gt-texto li { color: var(--fg-muted); }
    .gt-dica { margin-top: 18px; font-size: .85rem; color: var(--fg-subtle); }
    @media (max-width: 900px) {
        .gt-janela { width: 100vw; height: 100dvh; border: 0; border-radius: 0; }
        .gt-janela[open] { grid-template: auto minmax(0, 1fr) minmax(0, 1fr) / minmax(0, 1fr); }
        .gt-texto { border-left: 0; border-top: 1px solid var(--border); }
        .gt-palco.gt-ampliada img { width: 1000px; }
        .gt-barra { padding-left: 14px; }
        .gt-barra h2 { font-size: 1rem; }
    }
</style>
@endonce

<section class="gt" aria-labelledby="gt-h">
    <h2 id="gt-h">Veja o sistema por dentro</h2>
    <p class="gt-resumo">Toque em uma tela para abrir grande e ler o que ela faz.</p>
    <br>
    <ul class="gt-lista">
        @foreach ($telas as $arquivo => $tela)
            <li data-gt-tela>
                @foreach (['claro', 'escuro'] as $tema)
                    <a class="gt-foto gt-{{ $tema }}" href="{{ $pasta }}/{{ $arquivo }}-{{ $tema }}.webp" aria-label="Ampliar: {{ $tela['titulo'] }}">
                        <img src="{{ $pasta }}/{{ $arquivo }}-{{ $tema }}-p.webp" width="960" height="600" loading="lazy" alt="{{ $tela['alt'] }}">
                        <span aria-hidden="true">Ampliar</span>
                    </a>
                @endforeach
                <h3>{{ $tela['titulo'] }}</h3>
                <p class="gt-quem">{{ $tela['quem'] }}</p>
                <p class="gt-resumo">{{ $tela['resumo'] }}</p>
                <details class="gt-explica">
                    <summary>Ver a explicação</summary>
                    <ul>
                        @foreach ($tela['pontos'] as $ponto)
                            <li>{{ $ponto }}</li>
                        @endforeach
                    </ul>
                </details>
            </li>
        @endforeach
    </ul>

    <dialog class="gt-janela" aria-labelledby="gt-titulo">
        <div class="gt-barra">
            <h2 id="gt-titulo" aria-live="polite"></h2>
            <button type="button" data-gt-passo="-1" aria-label="Tela anterior">&larr;</button>
            <button type="button" data-gt-passo="1" aria-label="Próxima tela">&rarr;</button>
            <button type="button" data-gt-fechar>Fechar</button>
        </div>
        <div class="gt-palco" tabindex="0" role="group" aria-label="Foto da tela. Enter amplia ou reduz."><img alt=""></div>
        <div class="gt-texto" tabindex="0" role="group" aria-label="Explicação da tela">
            <p class="gt-quem"></p>
            <p class="gt-resumo"></p>
            <ul></ul>
            <p class="gt-dica">Toque na foto para ampliar ou reduzir. Ampliada, arraste para ver o resto.</p>
        </div>
    </dialog>
</section>

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        var secao = document.querySelector('.gt'), janela = secao.querySelector('dialog');
        if (!janela.showModal) return;
        secao.classList.add('gt-js');
        var telas = [].slice.call(secao.querySelectorAll('[data-gt-tela]'));
        var palco = janela.querySelector('.gt-palco'), foto = palco.querySelector('img'), texto = janela.querySelector('.gt-texto');
        var atual = 0;
        function mostrar(i) {
            atual = (i + telas.length) % telas.length;
            var tela = telas[atual];
            var link = tela.querySelector(document.documentElement.classList.contains('claro') ? '.gt-claro' : '.gt-escuro');
            foto.src = link.getAttribute('href');
            foto.alt = link.querySelector('img').alt;
            janela.querySelector('#gt-titulo').textContent = tela.querySelector('h3').textContent + ' (' + (atual + 1) + ' de ' + telas.length + ')';
            texto.querySelector('.gt-quem').textContent = tela.querySelector('.gt-quem').textContent;
            texto.querySelector('.gt-resumo').textContent = tela.querySelector('.gt-resumo').textContent;
            texto.querySelector('ul').innerHTML = tela.querySelector('.gt-explica ul').innerHTML;
            palco.classList.toggle('gt-ampliada', matchMedia('(max-width: 900px)').matches);
            palco.scrollTo(0, 0);
            texto.scrollTo(0, 0);
        }
        function ampliar(e) {
            var r = foto.getBoundingClientRect();
            var x = e && e.clientX ? (e.clientX - r.left) / r.width : 0, y = e && e.clientY ? (e.clientY - r.top) / r.height : 0;
            if (palco.classList.toggle('gt-ampliada')) {
                palco.scrollTo(x * foto.offsetWidth - palco.clientWidth / 2, y * foto.offsetHeight - palco.clientHeight / 2);
            }
        }
        telas.forEach(function (tela, i) {
            tela.querySelectorAll('.gt-foto').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
                    e.preventDefault();
                    mostrar(i);
                    janela.showModal();
                    document.documentElement.style.overflow = 'hidden';
                });
            });
        });
        janela.addEventListener('close', function () { document.documentElement.style.overflow = ''; });
        janela.addEventListener('click', function (e) {
            var passo = e.target.closest('[data-gt-passo]');
            if (e.target === janela || e.target.closest('[data-gt-fechar]')) janela.close();
            else if (passo) mostrar(atual + Number(passo.dataset.gtPasso));
            else if (e.target.closest('.gt-palco')) ampliar(e);
        });
        janela.addEventListener('keydown', function (e) {
            var ampliada = e.target === palco && palco.classList.contains('gt-ampliada');
            if (e.target === palco && e.key === 'Enter') ampliar();
            else if (!ampliada && e.key === 'ArrowRight') mostrar(atual + 1);
            else if (!ampliada && e.key === 'ArrowLeft') mostrar(atual - 1);
        });
    })();
</script>
@endpush
