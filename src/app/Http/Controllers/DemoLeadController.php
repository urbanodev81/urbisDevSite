<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use App\Support\Alertas\EmailFormatado;
use App\Support\Avisos\SinaisDoLogin;
use App\Support\Captcha\Altcha;
use App\Support\Contatos\CaixaDeContatos;
use App\Support\DemonstracaoDeChamados;
use App\Support\PergunteAosDados;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

/**
 * O formulário na frente de uma demonstração com `pede_contato` (decisão do
 * Ricardo, 11/10/2026): nome, e-mail e telefone, com o nosso captcha. Vira
 * lead na caixa da casa e libera a ferramenta para ESTA sessão.
 *
 * Desde 04/11/2026 (bloco 2 da 246) o lead é gravado no banco antes do
 * e-mail (`CaixaDeContatos`); a liberação continua uma marca na sessão. Nada do que o visitante fizer depois (o arquivo que ele escolher)
 * passa por aqui. A exceção é a demonstração de IA, que também registra o
 * contato no Sócrates: é lá que as perguntas dela são contadas.
 *
 * A central de chamados (30/12/2026) tem ficha própria, mais curta: nome, UM
 * canal (e-mail ou WhatsApp) e o que a empresa atende. Ela roda em outro
 * endereço, e quem abre a porta de lá é `entrarNosChamados`.
 */
class DemoLeadController extends Controller
{
    /** O mesmo lead não vira dois e-mails se a pessoa reenviar (ver ContactController). */
    private const JANELA_REPETICAO = 300;

    /**
     * Conta o clique em entrar, não o espaço aberto: voltar, recarregar ou achar a
     * demonstração cheia também gasta. Por isso a folga; quem protege as vagas é o
     * teto por endereço do outro lado (`DEMO_MAX_POR_IP`).
     */
    private const ENTRADAS_POR_DIA = 20;

    public function store(Request $request, Altcha $captcha, PergunteAosDados $ponte, CaixaDeContatos $caixa, string $slug)
    {
        $demo = config('demonstracoes.'.$slug);

        abort_unless(is_array($demo) && ($demo['pronta'] ?? false) && ($demo['pede_contato'] ?? false), 404);

        $validated = $slug === DemonstracaoDeChamados::DEMO
            ? $this->fichaCurta($request)
            : $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:15',
                'consent' => 'required|accepted',
                'captcha_token' => 'required|string',
            ], $this->mensagens());

        if (! $captcha->verificar($validated['captcha_token'])) {
            SinaisDoLogin::roboNoFormulario($request);

            return back()->withErrors(['captcha_token' => 'Falha na verificação de segurança. Recarregue a página e tente novamente.'])->withInput();
        }

        $chave = 'lead-demo:'.$slug.':'.hash('sha256', mb_strtolower((string) $validated['email']).'|'.$validated['phone']);

        if (Cache::add($chave, true, self::JANELA_REPETICAO)) {
            $this->avisar($demo, $slug, $validated, $chave, $caixa);
        }

        // A demonstração de IA conta as perguntas no Sócrates, por pessoa: o
        // contato é registrado lá antes de abrir. O lead já foi para a caixa
        // (ou para o log), então não se perde se o Sócrates estiver fora; só
        // a porta não abre.
        if ($slug === PergunteAosDados::DEMO) {
            $visitante = PergunteAosDados::visitante($validated['email'], $validated['phone']);

            if (! $ponte->registrarLead($visitante, $validated['name'], $validated['email'], $validated['phone'])) {
                return back()->withErrors(['captcha_token' => 'Recebemos o seu contato, mas a demonstração está fora do ar neste momento. Tente de novo em alguns minutos.'])->withInput();
            }

            $request->session()->put('demo_visitante', $visitante);
        }

        if ($slug === DemonstracaoDeChamados::DEMO) {
            $request->session()->put('demo_chamados_quem', DemonstracaoDeChamados::quem($validated['email'], $validated['phone']));
        }

        $liberadas = (array) $request->session()->get('demos_liberadas', []);
        $request->session()->put('demos_liberadas', array_values(array_unique([...$liberadas, $slug])));

        return redirect('/demonstracoes/'.$slug.'#ferramenta');
    }

    /**
     * Abre a central de chamados com um bilhete novo. É um GET à parte, e não o
     * redirect do formulário, porque a CSP (`form-action 'self'`) barra o
     * formulário que termina em outro endereço.
     */
    public function entrarNosChamados(Request $request)
    {
        abort_unless(DemonstracaoDeChamados::configurada(), 404);

        if (! in_array(DemonstracaoDeChamados::DEMO, (array) $request->session()->get('demos_liberadas', []), true)) {
            return redirect('/demonstracoes/'.DemonstracaoDeChamados::DEMO.'#porta');
        }

        // Por contato, e não por sessão: abrir outra aba anônima não zera a conta.
        $quem = 'demo-chamados:'.$request->session()->get('demo_chamados_quem', $request->session()->getId());

        if (! RateLimiter::attempt($quem, self::ENTRADAS_POR_DIA, fn () => true, 86400)) {
            return redirect('/demonstracoes/'.DemonstracaoDeChamados::DEMO.'#ferramenta')
                ->with('demo_cheia', 'Foram muitas entradas hoje com este contato. Tente de novo amanhã ou fale com a gente.');
        }

        return redirect()->away(DemonstracaoDeChamados::enderecoDeEntrada())
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex');
    }

    /**
     * Nome, um canal só e o ramo. Devolve no mesmo formato da ficha comum, com
     * o canal que não veio em null.
     *
     * @return array<string, mixed>
     */
    private function fichaCurta(Request $request): array
    {
        $contato = $request->input('contato');
        $porEmail = is_string($contato) && str_contains($contato, '@');

        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'contato' => $porEmail
                ? ['required', 'string', 'email', 'max:255']
                // Com DDD, com ou sem o 55: de 10 a 13 dígitos.
                : ['required', 'string', 'max:20', 'regex:/^\+?(?:[\s().-]*\d){10,13}[\s().-]*$/D'],
            'ramo' => ['required', 'string', Rule::in(array_keys(DemonstracaoDeChamados::RAMOS))],
            'ramo_outro' => 'nullable|string|max:80',
            'consent' => 'required|accepted',
            'captcha_token' => 'required|string',
        ], [
            ...$this->mensagens(),
            'contato.*' => 'Escreva um e-mail ou um WhatsApp com DDD.',
            'ramo.*' => 'Escolha o que a sua empresa atende.',
        ]);

        return [
            'name' => $dados['name'],
            'email' => $porEmail ? trim($dados['contato']) : null,
            'phone' => $porEmail ? null : trim($dados['contato']),
            'ramo' => DemonstracaoDeChamados::ramoLegivel($dados['ramo'], $dados['ramo_outro'] ?? null),
            'captcha_token' => $dados['captcha_token'],
        ];
    }

    /** @return array<string, string> */
    private function mensagens(): array
    {
        return ['captcha_token.required' => 'Aguarde a verificação de segurança terminar e envie de novo.'];
    }

    /**
     * Grava o lead (painel → Contatos) e manda o aviso para a caixa da casa.
     * Se o SMTP falhar (18/10/2026: o Zoho recusou a senha e isto virava 500),
     * o lead já está no banco; só com o banco também fora ele vai inteiro para
     * o log. A porta abre mesmo assim — o visitante fez a parte dele.
     */
    private function avisar(array $demo, string $slug, array $validated, string $chave, CaixaDeContatos $caixa): void
    {
        $contato = $caixa->guardar([
            'origem' => Contato::ORIGEM_DEMONSTRACAO,
            'demo' => $slug,
            'nome' => $validated['name'],
            'email' => $validated['email'],
            'telefone' => $validated['phone'],
            'ramo' => $validated['ramo'] ?? null,
        ]);

        try {
            $aviso = EmailFormatado::para((string) config('mail.from.address'))
                ->assunto('Lead da demonstração — '.$demo['titulo'])
                ->titulo('Alguém abriu uma demonstração do site')
                ->campos(array_filter([
                    'Demonstração' => $demo['titulo'],
                    'Nome' => $validated['name'],
                    'E-mail' => $validated['email'],
                    'Telefone' => $validated['phone'],
                    'O que a empresa atende' => $validated['ramo'] ?? null,
                ]))
                ->paragrafo($slug === DemonstracaoDeChamados::DEMO
                    ? 'Deixou o contato para usar a demonstração. O que a pessoa fizer lá dentro é apagado em 24 horas.'
                    : 'Deixou o contato para usar a demonstração. O que a pessoa fez lá dentro não chega ao servidor.')
                ->assinatura('Demonstrações — urbisdev.tech');

            // Quem deixou só o WhatsApp não tem para onde responder.
            if ($validated['email'] !== null) {
                $aviso->responderPara($validated['email'], $validated['name']);
            }

            $aviso->enviar();
            $caixa->emailEnviado($contato);
        } catch (\Throwable $e) {
            $caixa->emailFalhou($contato, $e);

            if ($contato !== null) {
                // O lead está no painel; o que falhou foi só o aviso.
                Log::error('Lead de demonstração gravado no painel, mas o e-mail de aviso não saiu', [
                    'contato' => $contato->uuid,
                    'erro' => $e->getMessage(),
                ]);
                $caixa->contarAoSocrates($contato);

                return;
            }

            Cache::forget($chave);

            Log::error('Lead de demonstração NÃO enviado — lead guardado aqui', [
                'erro' => $e->getMessage(),
                'demo' => $slug,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'ramo' => $validated['ramo'] ?? null,
            ]);

            return;
        }

        $caixa->contarAoSocrates($contato);

        Log::info('Lead de demonstração', ['demo' => $slug, 'contato' => $contato?->uuid]);
    }
}
