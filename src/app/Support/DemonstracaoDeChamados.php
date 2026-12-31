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

    /**
     * As telas da galeria, na ordem da página. A chave é o nome da foto em
     * `public/demos/chamados/`. Só entra o que existe no sistema: quem lê vai
     * entrar em seguida e conferir.
     */
    public const TELAS = [
        'gestor' => [
            'titulo' => 'Painel de prazos',
            'quem' => 'Gestor',
            'resumo' => 'O que estourou, o que está perto de vencer e o que está em dia, de todos os clientes.',
            'alt' => 'Painel do gestor: aviso de prazo estourado, contagem por situação do prazo e agenda dos próximos sete dias.',
            'pontos' => [
                'Os quatro números do alto separam os chamados abertos: prazo estourado, perto de vencer, dentro do prazo e com o relógio pausado.',
                'A faixa vermelha avisa qual chamado já passou do prazo e leva direto para ele.',
                'A agenda junta, nos próximos sete dias, os prazos dos chamados e as visitas marcadas.',
                'Logo abaixo fica a fila de prazo mais apertado, e a linha de resumo diz quantos chamados estão sem técnico.',
            ],
        ],
        'chamados' => [
            'titulo' => 'Lista de chamados',
            'quem' => 'Gestor e técnico',
            'resumo' => 'Todos os pedidos numa fila só, com a prioridade, a situação e o tempo que resta.',
            'alt' => 'Lista de chamados abertos com número, cliente, prioridade, situação e contagem do prazo em cores.',
            'pontos' => [
                'O prazo de cada chamado conta na tela: verde está em dia, laranja pede atenção e vermelho já estourou.',
                'Cada cliente tem o prazo do contrato dele. Um chamado crítico da farmácia vence antes de um chamado simples do escritório.',
                'Quando falta uma peça ou uma resposta do cliente, o relógio pausa e a lista mostra isso.',
                'Dá para buscar por número ou título, filtrar por tema e ver os encerrados.',
            ],
        ],
        'indicadores' => [
            'titulo' => 'Gráficos do atendimento',
            'quem' => 'Gestor',
            'resumo' => 'Se o volume está subindo, se o prazo está sendo cumprido e quem mais chama.',
            'alt' => 'Tela de indicadores: quatro números, colunas de chamados abertos e resolvidos por mês e linhas de atendimento no prazo.',
            'pontos' => [
                'As colunas comparam, mês a mês, quantos chamados chegaram e quantos foram resolvidos. Se a primeira passa a segunda, a fila está crescendo.',
                'As linhas mostram a parte respondida e a parte resolvida dentro do prazo do contrato.',
                'Mais abaixo, os chamados aparecem por prioridade e por cliente, com o cumprimento do prazo de cada um.',
                'Dá para ver 3, 6 ou 12 meses, de todos os clientes ou de um só, e abrir os mesmos números em tabela.',
            ],
        ],
        'chamado' => [
            'titulo' => 'Dentro de um chamado',
            'quem' => 'Técnico',
            'resumo' => 'A conversa com o cliente e as anotações da equipe no mesmo lugar, sem misturar as duas.',
            'alt' => 'Tela de um chamado: situação, empresa, técnico, resposta ao cliente e uma nota interna em amarelo.',
            'pontos' => [
                'O técnico assume o chamado, responde ao cliente e muda a situação sem sair da tela.',
                'A nota em amarelo é interna: só a equipe lê. O cliente vê apenas as respostas dele.',
                'O prazo fica no alto da tela o tempo todo, inclusive quando está pausado.',
                'Tudo fica registrado com data e autor, e quem entrar depois entende o caso sem perguntar.',
            ],
        ],
        'cliente' => [
            'titulo' => 'O que o seu cliente vê',
            'quem' => 'Cliente',
            'resumo' => 'Ele abre o chamado e acompanha sozinho, sem precisar ligar para saber em que pé está.',
            'alt' => 'Portal do cliente com os chamados em andamento e o prazo de cada um.',
            'pontos' => [
                'O cliente entra e vê só o que é da empresa dele.',
                'Cada pedido mostra a situação e o prazo combinado no contrato.',
                'Ele também acompanha onde está cada máquina que saiu para conserto.',
                'Menos telefonema para perguntar "e aí, já viram?", porque a resposta está na tela.',
            ],
        ],
        'relatorio' => [
            'titulo' => 'Relatório mensal do cliente',
            'quem' => 'Gestor e cliente',
            'resumo' => 'O documento em PDF que mostra ao cliente o serviço que ele paga e nem sempre percebe.',
            'alt' => 'Relatório mensal em PDF: resumo do mês, cumprimento do prazo em porcentagem, horas usadas e lista de chamados.',
            'pontos' => [
                'O resumo traz quantos chamados foram abertos e resolvidos, as visitas feitas e as máquinas retiradas.',
                'O cumprimento do prazo aparece em porcentagem, na primeira resposta e na solução.',
                'As horas usadas são comparadas com as horas do contrato, e o que passou aparece como excedente.',
                'Depois vem a lista do mês, chamado por chamado, dizendo qual foi resolvido no prazo e qual não foi.',
            ],
        ],
        'relatorios' => [
            'titulo' => 'Relatórios de todos os clientes',
            'quem' => 'Gestor',
            'resumo' => 'O sistema gera e envia o relatório de cada cliente no dia 1º, sem ninguém montar planilha.',
            'alt' => 'Lista de relatórios mensais por empresa, com os números do mês e o PDF de cada um.',
            'pontos' => [
                'No começo do mês, cada cliente com contrato em vigor recebe o relatório do mês anterior por e-mail.',
                'A lista guarda os números de cada mês, e o PDF pode ser baixado a qualquer momento.',
                'Se precisar, o gestor gera e envia à mão, escolhendo o cliente e o mês.',
                'Depois de gerado, o relatório não muda: o que o cliente recebeu é o que fica guardado.',
            ],
        ],
        'bancada' => [
            'titulo' => 'Máquina na bancada',
            'quem' => 'Técnico',
            'resumo' => 'Onde está cada máquina que saiu do cliente, em que estado saiu e quando volta.',
            'alt' => 'Ficha de um notebook na bancada: data da retirada, acessórios, estado em que saiu, próximo passo e comprovantes.',
            'pontos' => [
                'Na retirada ficam anotados os acessórios e o estado da máquina, o que evita discussão na devolução.',
                'O cliente recebe um comprovante e confirma a retirada por um link.',
                'Cada passo, da retirada à devolução, entra na linha do tempo com data e responsável.',
                'O prazo de devolução tem relógio próprio, que para enquanto a peça não chega.',
            ],
        ],
        'contratos' => [
            'titulo' => 'Contratos',
            'quem' => 'Gestor',
            'resumo' => 'O que foi combinado com cada cliente: vigência, valor do mês e horas incluídas.',
            'alt' => 'Lista de contratos por empresa, com vigência, valor mensal e franquia de horas.',
            'pontos' => [
                'É do contrato que saem os prazos dos chamados de cada cliente.',
                'A franquia é a quantidade de horas incluídas no mês. O relatório mensal mostra quanto foi usado.',
                'A vigência fica à vista, para ninguém descobrir tarde que um contrato venceu.',
                'Cada contrato pode ter o horário de atendimento dele, comercial ou plantão.',
            ],
        ],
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
