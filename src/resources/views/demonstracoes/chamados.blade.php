{{--
    Central de chamados (30/12/2026, pendência 324): o sistema de verdade, em
    outro endereço, com dado fictício. Primeiro as telas, depois a ficha curta
    (`DemoLeadController::fichaCurta`): quem chega ainda não viu nada para
    querer se cadastrar (31/12/2026). Liberada, o botão de entrar fica no topo.
    Sem nome de produto.

    Cada foto abre grande com a explicação (`partials/galeria-de-telas`). As
    fotos de `public/demos/chamados/` são da própria demonstração, nos dois
    temas: `<tela>-<tema>.webp` (1920 de largura) e `<tela>-<tema>-p.webp` (960).
--}}
@extends('layouts.site')

@section('titulo', 'Central de chamados — demonstração UrbisDev')
@section('descricao', 'Entre num sistema de chamados de verdade, com dados inventados: abra como cliente, atenda como técnico e acompanhe os prazos como gestor.')

@if (! $liberada)
@push('head')
    <script type="module" src="/vendor/altcha/pt-br-3.2.2.js"></script>
    <script type="module" src="/vendor/altcha/altcha-3.2.2.min.js"></script>
@endpush
@endif

@push('estilos')
@include('partials.demo-estilos')
<style>
    @include('partials.formulario-estilos')
    .ch-porta { margin-top: clamp(40px, 6vw, 64px); }
    .ch-atalho { margin-bottom: 32px; }
    .field select { min-height: 48px; }
    .field[hidden] { display: none; }
    .ch-ajuda { font-size: .85rem; line-height: 1.5; color: var(--fg-muted); }
</style>
@endpush

@section('conteudo')
    @include('partials.demo-topo', [
        'introducao' => 'Um sistema de atendimento completo para você usar. Abra um chamado como cliente, responda como técnico e veja os prazos como gestor, trocando de papel quando quiser.',
        'selo' => 'Dados inventados, apagados em 24 horas',
    ])

    <div class="container demo-corpo">
        @if ($liberada)
            <section class="demo-cartao demo-porta" id="ferramenta" aria-labelledby="ch-pronto-h">
                <h2 id="ch-pronto-h">Seu espaço está liberado</h2>
                <p>Ele é só seu: ninguém mais vê o que você fizer, e tudo é apagado em 24 horas. Não escreva dados reais. Cada vez que você abrir por aqui, começa um espaço novo.</p>
                @if (session('demo_cheia')) <p role="alert"><strong>{{ session('demo_cheia') }}</strong></p> @endif
                <a class="btn btn-primary" href="{{ route('demonstracao.chamados.entrar') }}" rel="nofollow">Entrar na central de chamados</a>
            </section>
        @else
            <p class="ch-atalho"><a class="btn btn-primary" href="#porta">Quero entrar e testar</a></p>
        @endif

        @include('partials.galeria-de-telas', ['pasta' => '/demos/chamados', 'telas' => \App\Support\DemonstracaoDeChamados::TELAS])

        @if (! $liberada)
            <section class="demo-cartao demo-porta ch-porta" id="porta" aria-labelledby="porta-h">
                <h2 id="porta-h">Gostou? Entre e use de verdade</h2>
                <p>Você entra sem senha, num espaço só seu, e troca de papel quando quiser. O seu contato fica com a UrbisDev, para conversarmos depois. Ele não vai para dentro do sistema de demonstração.</p>

                <form action="{{ url('/demonstracoes/'.$slug.'/liberar') }}" method="POST">
                    @csrf
                    <div class="field-row">
                        <div class="field">
                            <label for="ch-nome">Nome *</label>
                            <input type="text" id="ch-nome" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="ch-nome-e" @enderror>
                            @error('name') <span class="field-error" id="ch-nome-e">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label for="ch-contato">E-mail ou WhatsApp *</label>
                            <input type="text" id="ch-contato" name="contato" value="{{ old('contato') }}" required maxlength="255" autocapitalize="none" spellcheck="false" @error('contato') aria-invalid="true" aria-describedby="ch-contato-e" @enderror>
                            @error('contato') <span class="field-error" id="ch-contato-e">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="field">
                        <label for="ch-ramo">O que a sua empresa atende? *</label>
                        <select id="ch-ramo" name="ramo" required aria-describedby="ch-ramo-a @error('ramo') ch-ramo-e @enderror" @error('ramo') aria-invalid="true" @enderror>
                            <option value="">Escolha</option>
                            @foreach (\App\Support\DemonstracaoDeChamados::RAMOS as $chave => $rotulo)
                                <option value="{{ $chave }}" @selected(old('ramo') === $chave)>{{ $rotulo }}</option>
                            @endforeach
                        </select>
                        <span class="ch-ajuda" id="ch-ramo-a">O exemplo que você vai abrir é de uma empresa de TI. No seu, os assuntos dos chamados são os da sua área.</span>
                        @error('ramo') <span class="field-error" id="ch-ramo-e">{{ $message }}</span> @enderror
                    </div>
                    {{-- Sem JavaScript o campo aparece sempre; com ele, só em "Outro". --}}
                    <div class="field" id="ch-outro-campo">
                        <label for="ch-outro">Se escolheu "Outro", qual?</label>
                        <input type="text" id="ch-outro" name="ramo_outro" value="{{ old('ramo_outro') }}" maxlength="80">
                        @error('ramo_outro') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <div class="consent">
                            <input type="checkbox" id="ch-consent" name="consent" value="1" required>
                            <label for="ch-consent"><span>Autorizo o armazenamento dos meus dados para fins de contato, conforme a LGPD e a <a href="{{ url('/privacidade') }}">política de privacidade</a>.</span></label>
                        </div>
                        @error('consent') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field captcha">
                        <altcha-widget challenge="/captcha/desafio" name="captcha_token" language="pt-br" auto="onload" hidefooter hidelogo></altcha-widget>
                        @error('captcha_token') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div><button type="submit" class="btn btn-primary">Liberar a demonstração</button></div>
                </form>
            </section>
        @endif

        @include('partials.demo-chamada', ['chamada' => 'Montamos a central com os assuntos, os prazos e a marca da sua empresa.'])
    </div>
@endsection

@if (! $liberada)
@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        var ramo = document.getElementById('ch-ramo');
        var campo = document.getElementById('ch-outro-campo');
        function mostrar() { campo.hidden = ramo.value !== 'outro'; }
        campo.querySelector('label').textContent = 'Qual?';
        ramo.addEventListener('change', mostrar);
        mostrar();
    })();
</script>
@endpush
@endif
