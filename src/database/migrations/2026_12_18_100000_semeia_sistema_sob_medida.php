<?php

declare(strict_types=1);

use App\Support\ServicosDoSite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * O cartão "Sistema sob medida para a sua empresa" (18/12/2026), o PRIMEIRO
 * de "O que fazemos": a home passava a impressão de ser só de imobiliária.
 *
 * Mesmo desenho da `semeia_central_de_chamados`: só acrescenta, e só se não
 * houver cartão com o mesmo título (banco novo já nasce com ele pelo
 * `PADRAO`). Entra na frente: os outros descem uma casa, na ordem que a tela
 * deixou (`ordem` é sem sinal, então não dá para pôr abaixo de zero). Pelo
 * `DB::table`: não vai para a trilha.
 */
return new class extends Migration
{
    public function up(): void
    {
        $cartao = ServicosDoSite::SOB_MEDIDA;

        if (DB::table('servicos')->where('titulo', $cartao['titulo'])->exists()) {
            return;
        }

        DB::table('servicos')->increment('ordem');

        $agora = now();
        DB::table('servicos')->insert([
            ...$cartao,
            'ordem' => max(0, (int) DB::table('servicos')->min('ordem') - 1),
            'ativo' => true,
            'created_at' => $agora,
            'updated_at' => $agora,
        ]);

        ServicosDoSite::esquecer();
    }

    public function down(): void
    {
        // Não apaga: depois do up o cartão é da tela, e pode ter sido editado.
    }
};
