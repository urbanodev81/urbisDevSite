<?php

namespace App\Support\Alertas;

use App\Support\Avisos\AvisoAoOperador;
use App\Support\Avisos\EventoDoSistema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Exception\ExceptionInterface as ErroDeUsoDoTerminal;
use Throwable;

/**
 * Avisa o OPERADOR de um erro não tratado (o "500"): pelo Sócrates e por e-mail.
 *
 * Existe porque, até 29/09/2026, a tela de erro dizia que a equipe tinha sido
 * avisada e nenhum aviso saía: sem Sentry configurado e sem `report`, o erro
 * morria no log do contêiner (pendência 134). Mesmo desenho do alerta de 500
 * do USI (2fa5546), que também já passou por isso (pendência 131).
 *
 * - Destino com padrão (`security_alerts.alert_email`): alerta que depende de
 *   uma variável que alguém esqueceu não é alerta.
 * - Freio de 5 min por erro DISTINTO: um defeito numa rota movimentada não
 *   pode virar centenas de e-mails — a caixa que recebe tudo é a que ninguém lê.
 * - Nunca lança: quem avisa do erro não pode ser o segundo erro.
 * - Erro de banco sai sem a mensagem, que traz os valores: ErroParaFora (312).
 * - Desde 21/11/2026 (284 F3) vai também ao Sócrates (`erro.500`), ANTES do
 *   e-mail e sem depender dele. O freio de 5 min vale para os dois. O resumo
 *   leva o caminho sem a query string, que pode trazer token de redefinição.
 * - Erro de USO do terminal (comando que não existe, opção inválida, argumento
 *   faltando) não avisa: é engano de quem digitou, não defeito. Em 21/11/2026 um
 *   `php artisan` digitado errado na VPS saiu como 500 urgente no Telegram
 *   (pendência 285). Comando que roda e quebra continua avisando.
 */
class AlertaDeErro
{
    public const FREIO_MINUTOS = 5;

    public static function avisar(Throwable $e): void
    {
        if ($e instanceof ErroDeUsoDoTerminal) {
            return;
        }

        try {
            $mensagem = ErroParaFora::mensagem($e);
            $assinatura = $e::class.'|'.$e->getFile().':'.$e->getLine().'|'.$mensagem;
            if (! Cache::add('alerta-erro:'.md5($assinatura), true, now()->addMinutes(self::FREIO_MINUTOS))) {
                return;
            }

            AvisoAoOperador::relatar(
                EventoDoSistema::Erro500,
                'Erro 500: '.mb_strimwidth($mensagem ?: $e::class, 0, 80, '…'),
                class_basename($e).' em '.basename($e->getFile()).':'.$e->getLine()
                    .' · '.(app()->runningInConsole() ? 'cli' : request()->method().' /'.ltrim(request()->path(), '/')),
            );

            $destino = config('security_alerts.alert_email');
            if (! $destino) {
                return;
            }

            $servico = (string) config('security_alerts.service', config('app.name'));
            EmailFormatado::para($destino)
                ->assunto("[{$servico}] Erro 500: ".mb_strimwidth($mensagem, 0, 80, '…'))
                ->titulo('Erro não tratado')
                ->paragrafo("Um erro não tratado aconteceu em {$servico}.")
                ->campos([
                    'URL' => ErroParaFora::url(),
                    'Erro' => $e::class.': '.$mensagem,
                    'Onde' => $e->getFile().':'.$e->getLine(),
                ])
                ->paragrafo('Repetições do mesmo erro nos próximos '.self::FREIO_MINUTOS.' min não geram outro e-mail.')
                ->remetente($servico)
                ->assinatura("Aviso automático — {$servico}")
                ->enviar();
        } catch (Throwable $falha) {
            Log::error('[alerta-erro] falha ao avisar: '.$falha->getMessage());
        }
    }
}
