{{-- O cartão de trabalho do portfólio: usado na home e em /trabalhos. --}}
<style>
    .sr-only { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0; }
    .trabalhos { display: grid; gap: 20px; }
    @media (min-width: 720px) { .trabalhos { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1080px) { .trabalhos { grid-template-columns: repeat(3, 1fr); } }
    .trabalho { display: flex; flex-direction: column; background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-card); overflow: hidden; color: var(--fg-muted); }
    .trabalho-tela { aspect-ratio: 16 / 10; background: var(--bg); border-bottom: 1px solid var(--border); display: grid; place-items: center; overflow: hidden; }
    .trabalho-tela img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
    .trabalho-tela span { font-family: var(--font-mono); font-size: .72rem; letter-spacing: .14em; text-transform: uppercase; color: var(--fg-subtle); padding: 16px; text-align: center; }
    .trabalho-corpo { display: flex; flex-direction: column; gap: 8px; padding: 20px 22px 22px; flex: 1; }
    .trabalho-estado { align-self: flex-start; font-family: var(--font-mono); font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; color: var(--fg-subtle); display: inline-flex; align-items: center; gap: 8px; }
    .trabalho-estado::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--fg-subtle); flex: none; }
    .trabalho-estado[data-estado="no-ar"]::before { background: var(--accent); }
    .trabalho-titulo { font-family: var(--font-display); font-size: 1.25rem; font-weight: 700; color: var(--fg); }
    .trabalho-tipo { font-size: .9rem; color: var(--fg-subtle); }
    .trabalho-corpo p { font-size: .96rem; line-height: 1.6; }
    .trabalho-visitar { margin-top: auto; padding-top: 8px; font-weight: 600; color: var(--accent); text-decoration: none; min-height: 44px; display: inline-flex; align-items: center; align-self: flex-start; }
    .trabalho-visitar:hover { text-decoration: underline; }
    /* Vídeos (19/12/2026): em pé (Shorts) é o formato comum, então a grade é de colunas estreitas. */
    .videos { display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(220px, 280px)); }
    .video { display: flex; flex-direction: column; background: var(--surface); border: 1px solid var(--border); border-radius: var(--r-card); overflow: hidden; color: var(--fg-muted); }
    .video[data-formato="horizontal"] { grid-column: span 2; }
    @media (max-width: 520px) { .video[data-formato="horizontal"] { grid-column: auto; } }
    .video-tela { position: relative; display: block; width: 100%; aspect-ratio: 9 / 16; background: var(--bg); border: 0; border-bottom: 1px solid var(--border); overflow: hidden; color: #fff; }
    .video[data-formato="horizontal"] .video-tela { aspect-ratio: 16 / 9; }
    /* A capa do YouTube é 4:3 com o vídeo no meio: o recorte pelo centro mostra só o vídeo. */
    .video-tela img { width: 100%; height: 100%; object-fit: cover; object-position: center; display: block; }
    .video-play { position: absolute; inset: 0; margin: auto; width: 64px; height: 64px; border-radius: 50%; display: grid; place-items: center; background: rgba(0, 0, 0, .62); box-shadow: 0 0 0 2px rgba(255, 255, 255, .85); }
    .video-tela:hover .video-play, .video-tela:focus-visible .video-play { background: rgba(0, 0, 0, .82); box-shadow: 0 0 0 3px var(--accent); }
    .video-tela:focus-visible { outline: 3px solid var(--accent); outline-offset: -3px; }
    .video .trabalho-tipo a { color: var(--accent); }
</style>
