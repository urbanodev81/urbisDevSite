<?php

declare(strict_types=1);

namespace App\Support;

use Throwable;
use UrbanoDev\AvisoNoSite\AvisosNoAr;

/**
 * Os avisos que abrem para o visitante (pacote `urbanodev/aviso-no-site`, 293).
 *
 * O layout público lê só por aqui. **Banco fora → nenhum aviso**, e a página
 * abre igual (`SitePublicoSemBancoTest`): o site não depende do banco. Sem
 * cache de propósito: o aviso entra e sai pela hora.
 */
final class AvisosDoSite
{
    /** Nome da memória do visitante no navegador. Não mude: quem marcou "Não mostrar mais" voltaria a ver. */
    public const CHAVE = 'urbisdev';

    /** O `--accent` do escuro, em hex porque o pacote calcula o texto por cima. No site, o CSS do layout troca pelo token do tema. */
    public const COR = '#F5A524';

    /** @return list<array<string, mixed>> */
    public static function noAr(): array
    {
        try {
            return AvisosNoAr::paraOSite(null);
        } catch (Throwable $e) {
            report($e);

            return [];
        }
    }
}
