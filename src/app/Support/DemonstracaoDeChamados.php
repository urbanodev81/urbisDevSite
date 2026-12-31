<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

/**
 * A porta da demonstração "Central de chamados" (30/12/2026, pendência 324).
 *
 * O sistema roda em outro endereço, com dado fictício. O contato da ficha fica
 * AQUI (painel, Contatos); para lá vai só um bilhete assinado, sem nome, e-mail
 * nem telefone, porque endereço fica em histórico e em log.
 *
 * Formato combinado com quem recebe (topo de `Bilhete.php`, no repositório do
 * sistema de chamados): `<expira>.<codigo>.<assinatura>`, com `expira` em
 * segundos (Unix), `codigo` de 32 letras ou números e `assinatura` =
 * HMAC-SHA256 em hexadecimal de `<expira>.<codigo>`. Vale 10 minutos e uma vez.
 */
final class DemonstracaoDeChamados
{
    public const DEMO = 'chamados';

    public const OUTRO = 'outro';

    /** O que a empresa atende. Diz qual pacote de temas vale fazer primeiro. */
    public const RAMOS = [
        'ti' => 'TI e informática',
        'predial' => 'Manutenção predial',
        'climatizacao' => 'Ar-condicionado e refrigeração',
        'seguranca' => 'Câmeras, alarmes e portões',
        'elevadores' => 'Elevadores',
        'telecom' => 'Internet e telefonia',
        'equipamentos' => 'Máquinas e equipamentos',
        self::OUTRO => 'Outro',
    ];

    private const VALIDADE_SEGUNDOS = 600;

    public static function configurada(): bool
    {
        return filled(config('demo_chamados.url')) && filled(config('demo_chamados.segredo'));
    }

    /** O resumo do contato, para contar entradas por dia sem guardar o contato na conta. */
    public static function quem(?string $email, ?string $telefone): string
    {
        $digitos = (string) preg_replace('/\D/', '', (string) $telefone);
        $digitos = strlen($digitos) > 11 && str_starts_with($digitos, '55') ? substr($digitos, 2) : $digitos;

        return hash_hmac('sha256', $email !== null ? mb_strtolower(trim($email)) : $digitos, (string) config('app.key'));
    }

    /** Endereço de entrada com um bilhete novo. */
    public static function enderecoDeEntrada(): string
    {
        $corpo = (now()->getTimestamp() + self::VALIDADE_SEGUNDOS).'.'.Str::random(32);
        $assinatura = hash_hmac('sha256', $corpo, (string) config('demo_chamados.segredo'));

        return config('demo_chamados.url').'/demonstracao?bilhete='.$corpo.'.'.$assinatura;
    }

    /** O ramo como o painel mostra: o rótulo da lista ou o que a pessoa escreveu em "Outro". */
    public static function ramoLegivel(string $chave, ?string $outro): string
    {
        $outro = trim((string) $outro);

        return $chave === self::OUTRO && $outro !== '' ? 'Outro: '.$outro : self::RAMOS[$chave];
    }
}
