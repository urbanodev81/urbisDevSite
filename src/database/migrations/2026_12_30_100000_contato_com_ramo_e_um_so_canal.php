<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A ficha da "Central de chamados" pede e-mail OU WhatsApp, e o que a empresa
 * atende (30/12/2026, pendência 324). Os outros formulários continuam exigindo
 * os dois canais: quem obriga é a validação de cada um.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contatos', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('telefone', 20)->nullable()->change();
            $table->string('ramo', 120)->nullable()->comment('o que a empresa atende, na ficha da central de chamados');
        });
    }

    public function down(): void
    {
        DB::table('contatos')->whereNull('email')->update(['email' => '']);
        DB::table('contatos')->whereNull('telefone')->update(['telefone' => '']);

        Schema::table('contatos', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('telefone', 20)->nullable(false)->change();
            $table->dropColumn('ramo');
        });
    }
};
