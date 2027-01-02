<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Auditoria\Auditable;
use UrbanoDev\AvisoNoSite\Models\AvisoNoSite;

/**
 * A trilha de auditoria dos avisos do site (293). Só isso: quem grava é sempre
 * o `GravarAviso` do pacote, que cria o model DELE, e por isso estender com
 * `Auditable` (como no Financeiro) não bastaria. O `AppServiceProvider` ouve os
 * eventos do model do pacote e chama `auditar()`, que copia o estado para cá.
 */
class AvisoDoSite extends AvisoNoSite
{
    use Auditable;

    public static function auditar(AvisoNoSite $aviso, string $evento): void
    {
        $copia = new self;
        $copia->attributes = $aviso->attributes;
        $copia->original = $aviso->original;
        $copia->changes = $aviso->changes;
        $copia->exists = $aviso->exists;

        $copia->registrarAuditoria($evento);
    }
}
