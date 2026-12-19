{{--
    Os trabalhos da casa, por categoria. A lista vem do Sócrates
    (App\Support\Portfolio): é lá que se marca o que aparece, em que
    prateleira e se o nome do cliente pode sair.
--}}
@extends('layouts.site')

@section('titulo', 'Trabalhos — UrbisDev')
@section('descricao', 'Sites, sistemas e vídeos que a UrbisDev já fez, por tipo: o que está no ar e o que está em construção.')

@push('estilos')
@include('partials.demo-estilos')
@include('partials.trabalho-estilos')
<style>
    /* O filtro gruda logo abaixo do cabeçalho (68px) enquanto se rola a lista. */
    .trabalhos-filtro { position: sticky; top: 68px; z-index: 40; background: var(--bg); border-bottom: 1px solid var(--border); padding-block: 12px; margin-top: 28px; }
    .trabalhos-indice { display: flex; flex-wrap: wrap; gap: 10px; list-style: none; padding-block: 0; margin-block: 0; }
    .trabalhos-indice a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border: 1px solid var(--border); border-radius: 999px; text-decoration: none; font-size: .92rem; font-weight: 500; color: var(--fg-muted); }
    .trabalhos-indice a:hover { border-color: var(--accent); color: var(--fg); }
    @media (max-width: 640px) {
        .trabalhos-indice { flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; }
        .trabalhos-indice a { white-space: nowrap; }
    }
    .trabalhos-categoria { padding-block: clamp(36px, 5vw, 56px) 0; scroll-margin-top: 140px; }
    .trabalhos-categoria h2 { font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 8px; }
    .trabalhos-categoria > p { max-width: 62ch; margin-bottom: 24px; }
    .trabalhos-fim { padding-block: clamp(40px, 6vw, 64px) clamp(56px, 8vw, 96px); }
</style>
@endpush

@section('conteudo')
    <section class="demo-topo" aria-labelledby="trabalhos-titulo">
        <div class="container">
            <span class="eyebrow">Trabalhos</span>
            <h1 id="trabalhos-titulo">O que já saiu daqui.</h1>
            <p>Sites, sistemas e vídeos feitos pela casa, separados por tipo. Onde o cliente ainda não autorizou o nome, mostramos só o que o trabalho é.</p>
        </div>
    </section>

    @if (count($categorias) + ($videos ? 1 : 0) > 1)
        <nav class="trabalhos-filtro" aria-label="Tipos de trabalho">
            <ul class="container trabalhos-indice">
                @foreach ($categorias as $categoria)
                    <li><a href="#{{ $categoria['chave'] }}">{{ $categoria['nome'] }}</a></li>
                @endforeach
                @if ($videos)
                    <li><a href="#videos">Vídeos</a></li>
                @endif
            </ul>
        </nav>
    @endif

    <div class="container">
        @foreach ($categorias as $categoria)
            <section class="trabalhos-categoria" id="{{ $categoria['chave'] }}" aria-labelledby="titulo-{{ $categoria['chave'] }}">
                <h2 id="titulo-{{ $categoria['chave'] }}">{{ $categoria['nome'] }}</h2>
                @if ($categoria['descricao'])
                    <p>{{ $categoria['descricao'] }}</p>
                @endif
                <div class="trabalhos">
                    @foreach ($categoria['itens'] as $item)
                        @include('partials.trabalho-cartao', ['item' => $item, 'categoria' => $categoria, 'nivel' => 'h3'])
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- Vídeos (19/12/2026): do mesmo portfólio do Sócrates, só de cliente que autorizou o nome. --}}
        @if ($videos)
            <section class="trabalhos-categoria" id="videos" aria-labelledby="titulo-videos">
                <h2 id="titulo-videos">Vídeos</h2>
                <p>Vídeos que fizemos para clientes, para as redes e para o site deles. Clique para assistir aqui mesmo.</p>
                <div class="videos">
                    @foreach ($videos as $video)
                        @include('partials.video-cartao', ['video' => $video, 'nivel' => 'h3'])
                    @endforeach
                </div>
            </section>
        @endif

        <p class="trabalhos-fim"><a class="btn btn-primary" href="{{ url('/#contato') }}">Quero um assim</a></p>
    </div>
@endsection
