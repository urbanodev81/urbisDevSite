{{--
    Um vídeo do portfólio (19/12/2026). `$video` vem de App\Support\Portfolio,
    já conferido. É um link para o YouTube: sem JavaScript, ele abre lá. Com
    JavaScript, o clique troca o link pelo player `youtube-nocookie` aqui
    mesmo. Antes do clique, nada do YouTube carrega na página.
--}}
<article class="video" data-formato="{{ $video['formato'] }}">
    <a class="video-tela" href="{{ \App\Support\Portfolio::linkDoVideo($video) }}" target="_blank" rel="noopener"
       data-youtube="{{ $video['youtube'] }}" data-titulo="{{ $video['titulo'] }}">
        @if ($video['capa'])
            <img src="{{ url('/trabalhos/capturas/'.$video['capa']) }}" alt="" loading="lazy" decoding="async"
                 width="{{ $video['formato'] === 'vertical' ? 360 : 640 }}" height="{{ $video['formato'] === 'vertical' ? 640 : 360 }}">
        @endif
        <span class="video-play" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="28" height="28" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg>
        </span>
        <span class="sr-only">Assistir ao vídeo “{{ $video['titulo'] }}”</span>
    </a>
    <div class="trabalho-corpo">
        <{{ $nivel ?? 'h3' }} class="trabalho-titulo">{{ $video['titulo'] }}</{{ $nivel ?? 'h3' }}>
        @if ($video['nome'])
            <p class="trabalho-tipo">
                @if ($video['url'])
                    Para <a href="{{ $video['url'] }}" target="_blank" rel="noopener">{{ $video['nome'] }}<span class="sr-only"> (abre em outra aba)</span></a>
                @else
                    Para {{ $video['nome'] }}
                @endif
            </p>
        @endif
        @if ($video['resumo'])
            <p>{{ $video['resumo'] }}</p>
        @endif
    </div>
</article>

@pushOnce('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    // Vídeo do portfólio: o clique troca o link pelo player sem cookie. O id
    // é conferido de novo aqui; só esse endereço passa pela CSP (`frame-src`).
    document.addEventListener('click', function (evento) {
        var link = evento.target.closest('a[data-youtube]');
        if (!link || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.button !== 0) return;
        var id = link.getAttribute('data-youtube');
        if (!/^[A-Za-z0-9_-]{11}$/.test(id)) return;
        evento.preventDefault();
        var player = document.createElement('iframe');
        player.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&playsinline=1&rel=0';
        player.title = 'Vídeo: ' + link.getAttribute('data-titulo');
        player.className = 'video-tela';
        player.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture; fullscreen');
        player.setAttribute('allowfullscreen', '');
        player.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        link.replaceWith(player);
        player.focus();
    });
</script>
@endPushOnce
