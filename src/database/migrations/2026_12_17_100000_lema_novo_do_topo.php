<?php

declare(strict_types=1);

use App\Support\ConfiguracaoDoSite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Lema novo do topo (17/12/2026): "Software que resolve problemas reais" era
 * abstrato; passa a dizer o que vendemos. O padrão do catálogo já mudou; aqui
 * só se troca a linha GRAVADA se ela ainda for o lema antigo. Texto que alguém
 * escreveu no painel ganha da migration. Pelo `DB::table`, como as sementes:
 * não vai para a trilha.
 */
return new class extends Migration
{
    private const ANTIGO = 'Software que resolve *problemas reais*.';

    private const NOVO = 'Sites e sistemas *para o seu negócio*.';

    public function up(): void
    {
        DB::table('configuracoes')
            ->where('chave', 'home.hero_titulo')
            ->where('valor', self::ANTIGO)
            ->update(['valor' => self::NOVO, 'updated_at' => now()]);

        ConfiguracaoDoSite::esquecer();
    }

    public function down(): void
    {
        DB::table('configuracoes')
            ->where('chave', 'home.hero_titulo')
            ->where('valor', self::NOVO)
            ->update(['valor' => self::ANTIGO, 'updated_at' => now()]);

        ConfiguracaoDoSite::esquecer();
    }
};
