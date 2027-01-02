<?php

declare(strict_types=1);

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Support\AvisosDoSite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use UrbanoDev\AvisoNoSite\Acoes\GravarAviso;
use UrbanoDev\AvisoNoSite\Frequencia;
use UrbanoDev\AvisoNoSite\Kits;
use UrbanoDev\AvisoNoSite\Models\AvisoNoSite;
use UrbanoDev\AvisoNoSite\Origem;

/**
 * Site › Avisos (293, ADR 0008 do Sócrates; aqui desde 01/01/2027).
 *
 * O recado que abre numa janela para quem visita o site (datas, recesso).
 * Veio da WJ. Toda gravação passa pelo `GravarAviso` do pacote
 * `urbanodev/aviso-no-site`, o mesmo do comando `aviso-no-site:gravar`. Site de
 * um dono só: escopo nulo. Quem lê para o site é `App\Support\AvisosDoSite`.
 *
 * Arquivar, não excluir (regra da casa): volta por "Restaurar".
 */
class AvisoDoSiteController extends Controller
{
    public function index(Request $request): Response
    {
        $arquivados = $request->boolean('arquivados');
        $fuso = (string) config('aviso-no-site.fuso');

        return Inertia::render('Painel/AvisosDoSite/Index', [
            'avisos' => AvisoNoSite::query()
                ->when($arquivados, fn ($q) => $q->onlyTrashed())
                ->with('midiaDaImagem')
                ->naOrdem()
                ->get()
                ->map(fn (AvisoNoSite $a) => [
                    'uuid' => $a->uuid,
                    'titulo' => $a->titulo,
                    'texto' => $a->texto,
                    'botao_rotulo' => $a->botao_rotulo,
                    'botao_link' => $a->botao_link,
                    'kit' => $a->kit,
                    'imagem' => ($m = $a->imagem()) ? ['url' => $m->url(), 'largura' => $m->largura, 'altura' => $m->altura] : null,
                    'imagem_alt' => $a->imagem_alt,
                    'ativo' => $a->ativo,
                    'inicio' => $a->inicio?->copy()->setTimezone($fuso)->format('Y-m-d\TH:i'),
                    'fim' => $a->fim?->copy()->setTimezone($fuso)->format('Y-m-d\TH:i'),
                    'frequencia' => $a->frequencia->value,
                    'intervalo_horas' => $a->intervalo_horas,
                    'prioridade' => $a->prioridade,
                    'versao' => $a->versao,
                    'atualizado_em' => $a->atualizado_em?->toIso8601String(),
                    'situacao' => $a->situacao(),
                    'da_urbano' => $a->origem === Origem::Socrates,
                ]),
            'arquivados' => $arquivados,
            'totais' => [AvisoNoSite::query()->count(), AvisoNoSite::onlyTrashed()->count()],
            'kits' => Kits::paraOPainel(),
            'frequencias' => collect(Frequencia::cases())->map(fn (Frequencia $f) => ['valor' => $f->value, 'rotulo' => $f->rotulo()]),
            'limites' => config('aviso-no-site.limites'),
            'marca' => [
                'cor' => AvisosDoSite::COR,
                'nome' => config('marca.nome'),
                'site' => AvisosDoSite::CHAVE,
            ],
        ]);
    }

    public function store(Request $request, GravarAviso $gravar): RedirectResponse
    {
        $this->validarArquivo($request);
        $gravar(null, $this->dados($request), null, $request->file('imagem'), Origem::Cliente, $request->user()->id);

        return back()->with('sucesso', 'Aviso cadastrado.');
    }

    public function update(Request $request, AvisoNoSite $aviso, GravarAviso $gravar): RedirectResponse
    {
        $this->validarArquivo($request);
        $gravar($aviso, $this->dados($request), null, $request->file('imagem'), Origem::Cliente, $request->user()->id);

        return back()->with('sucesso', 'Aviso atualizado.');
    }

    /**
     * Liga ou desliga sem abrir o formulário (não muda a versão). O botão diz o
     * estado que quer: inverter o do banco religaria o aviso numa aba antiga.
     */
    public function alternar(Request $request, AvisoNoSite $aviso): RedirectResponse
    {
        $request->validate(['ativo' => ['required', 'boolean']]);
        $aviso->update(['ativo' => $request->boolean('ativo')]);

        return back()->with('sucesso', $aviso->ativo ? 'Aviso ligado.' : 'Aviso desligado.');
    }

    public function destroy(AvisoNoSite $aviso): RedirectResponse
    {
        $aviso->delete();

        return back()->with('sucesso', 'Aviso arquivado. Dá para restaurar em Arquivados.');
    }

    public function restore(string $aviso): RedirectResponse
    {
        AvisoNoSite::onlyTrashed()->where('uuid', $aviso)->firstOrFail()->restore();

        return back()->with('sucesso', 'Aviso restaurado.');
    }

    /**
     * O formulário vai como multipart, e nele o navegador troca `\n` por `\r\n`:
     * sem desfazer, o servidor conta mais letras que a tela e recusa no limite.
     *
     * @return array<string, mixed>
     */
    private function dados(Request $request): array
    {
        $dados = $request->except('imagem');
        if (is_string($dados['texto'] ?? null)) {
            $dados['texto'] = str_replace("\r\n", "\n", $dados['texto']);
        }

        return $dados;
    }

    /** `mimes` explícito e não só `image`: `image` aceita SVG. */
    private function validarArquivo(Request $request): void
    {
        $request->validate([
            'imagem' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [], ['imagem' => 'imagem']);
    }
}
