<?php

declare(strict_types=1);

use App\Support\LancamentosDoSite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * O banner deixa de ser só de imobiliária (18/12/2026): entra o slide "sob
 * medida" na FRENTE, a WJ e o Garden no FIM, e o Imóveis Jacob fica OCULTO
 * (não apagado: volta pela tela Site › Lançamentos).
 *
 * Mesmo cuidado da `semeia_central_de_chamados`: cada slide só entra se não
 * houver outro com o mesmo título (banco novo já nasce com eles pelo
 * `PADRAO`). A ordem que a tela deixou se mantém: os de hoje descem uma casa
 * para o sob medida entrar em primeiro (`ordem` é sem sinal). Pelo
 * `DB::table`: não vai para a trilha.
 */
return new class extends Migration
{
    public function up(): void
    {
        $agora = now();
        $falta = fn (array $slide) => ! DB::table('lancamentos')->where('titulo', $slide['titulo'])->exists();
        $inserir = fn (array $slide, int $ordem) => DB::table('lancamentos')->insert([
            ...$slide, 'ordem' => $ordem, 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora,
        ]);

        if ($falta(LancamentosDoSite::SOB_MEDIDA)) {
            DB::table('lancamentos')->increment('ordem');
            $inserir(LancamentosDoSite::SOB_MEDIDA, max(0, (int) DB::table('lancamentos')->min('ordem') - 1));
        }

        foreach ([LancamentosDoSite::WJ, LancamentosDoSite::GARDEN] as $slide) {
            if ($falta($slide)) {
                $inserir($slide, (int) DB::table('lancamentos')->max('ordem') + 1);
            }
        }

        DB::table('lancamentos')->where('titulo', LancamentosDoSite::JACOB['titulo'])->update(['ativo' => false, 'updated_at' => $agora]);

        LancamentosDoSite::esquecer();
    }

    public function down(): void
    {
        // Não apaga nem religa: depois do up os slides são da tela.
    }
};
