# UrbisDev

> {{ $site('empresa.descricao') }} Empresa brasileira, atende todo o Brasil, em português.

Fazemos o código, o servidor e o acompanhamento depois de publicado. Todo projeto passa por testes automatizados, revisão de segurança, acessibilidade desde o desenho e cuidado com a LGPD.

@php
    // Site › Serviços (bloco 4b). Texto puro (text/plain + nosniff): `{!! !!}`
    // para o apóstrofo não virar &#039;.
    $servicos = \App\Support\ServicosDoSite::lista();
@endphp
@if ($servicos)
## O que fazemos

@foreach ($servicos as $s)
- {!! $s['titulo'] !!} ({{ mb_strtolower($s['situacao_rotulo']) }}): {!! $s['texto'] !!}@if ($s['link_url']) [{!! $s['link_rotulo'] !!}]({!! $s['link_url'] !!})@endif

@endforeach

@endif
@if ($trabalhos)
## Trabalhos

@foreach ($trabalhos as $categoria)
### {!! $categoria['nome'] !!}

@foreach ($categoria['itens'] as $t)
@php
    // Uma linha só: diretiva Blade colada em outra (`@endif@if`) não é lida.
    // Quebra de linha no resumo do Sócrates viraria texto solto (ou um "##")
    // fora do item: todo espaço vira um espaço só.
    $plano = fn (?string $texto) => trim(preg_replace('/\s+/u', ' ', (string) $texto));
    $linha = '- '.$plano($t['titulo'])
        .($t['nome'] ? ' ('.$plano($t['nome']).')' : '')
        .($t['estado'] === 'em-construcao' ? ' [em construção]' : '')
        .($t['resumo'] ? ': '.$plano($t['resumo']) : '')
        .($t['url'] ? ' <'.$t['url'].'>' : '');
@endphp
{!! $linha !!}
@endforeach

@endforeach
Mais em {{ url('/trabalhos') }}.

@endif
@if (! empty($videos))
## Vídeos

@foreach ($videos as $v)
@php
    // Mesma regra dos trabalhos: uma linha por vídeo, espaço vira um espaço só.
    $plano = fn (?string $texto) => trim(preg_replace('/\s+/u', ' ', (string) $texto));
    $linha = '- '.$plano($v['titulo'])
        .($v['nome'] ? ' (para '.$plano($v['nome']).')' : '')
        .($v['resumo'] ? ': '.$plano($v['resumo']) : '')
        .' <'.\App\Support\Portfolio::linkDoVideo($v).'>';
@endphp
{!! $linha !!}
@endforeach

Mais em {{ url('/trabalhos#videos') }}.

@endif
## Contato

- E-mail: {{ $site('contato.email') }}
- WhatsApp: {{ \App\Support\ConfiguracaoDoSite::telefone() }}
- Formulário: {{ url('/#contato') }}

## Páginas

@foreach ($paginas as $caminho => $nome)
- [{{ \Illuminate\Support\Str::before($nome, ' — ') }}]({{ url($caminho) }}){{ str_contains($nome, ' — ') ? ': '.\Illuminate\Support\Str::after($nome, ' — ') : '' }}
@endforeach
