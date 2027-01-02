<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;
use UrbanoDev\AvisoNoSite\AvisosNoAr;

/**
 * Os avisos que abrem para o visitante (pacote `urbanodev/aviso-no-site`, 293).
 *
 * O layout público lê só por aqui. **Banco fora → nenhum aviso**, e a página
 * abre igual (`SitePublicoSemBancoTest`): o site não depende do banco.
 *
 * Banco LENTO também não pode segurar o site: a resposta (até a falha) vale
 * `SEGUNDOS`, uma visita por vez vai ao banco e a consulta desiste em 2 s. O
 * preço é o aviso entrar ou sair pela hora com até 1 min de atraso; gravar no
 * painel limpa na hora (`esquecer`, chamado no `AppServiceProvider`).
 */
final class AvisosDoSite
{
    /** Nome da memória do visitante no navegador. Não mude: quem marcou "Não mostrar mais" voltaria a ver. */
    public const CHAVE = 'urbisdev';

    /** O `--accent` do escuro, em hex porque o pacote calcula o texto por cima. No site, o CSS do layout troca pelo token do tema. */
    public const COR = '#F5A524';

    private const CHAVE_CACHE = 'avisos-do-site.no-ar';

    private const CHAVE_VEZ = 'avisos-do-site.consultando';

    private const SEGUNDOS = 60;

    /** @return list<array<string, mixed>> */
    public static function noAr(): array
    {
        try {
            $guardados = Cache::get(self::CHAVE_CACHE);
            if (is_array($guardados)) {
                return $guardados;
            }

            // Outra visita já está perguntando ao banco: esta abre sem aviso.
            if (! Cache::add(self::CHAVE_VEZ, true, self::SEGUNDOS)) {
                return [];
            }

            try {
                $avisos = self::consultar();
            } catch (Throwable $e) {
                report($e);
                $avisos = [];
            }

            Cache::put(self::CHAVE_CACHE, $avisos, self::SEGUNDOS);
            Cache::forget(self::CHAVE_VEZ);

            return $avisos;
        } catch (Throwable $e) {
            report($e);

            return [];
        }
    }

    public static function esquecer(): void
    {
        Cache::forget(self::CHAVE_CACHE);
        Cache::forget(self::CHAVE_VEZ);
    }

    /** @return list<array<string, mixed>> */
    private static function consultar(): array
    {
        return DB::transaction(function () {
            DB::statement("SET LOCAL statement_timeout = '2s'");

            return AvisosNoAr::paraOSite(null);
        });
    }
}
