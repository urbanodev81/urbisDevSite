<?php

/*
 * A demonstração "Central de chamados" roda em outro endereço (30/12/2026).
 * Sem os dois valores ela não existe no site: some da lista e responde 404.
 */
return [

    // Raiz da instância de demonstração, sem barra no fim.
    'url' => rtrim((string) env('DEMO_CHAMADOS_URL', ''), '/'),

    // O MESMO valor do `DEMO_SEGREDO` de lá: assina o bilhete de entrada.
    'segredo' => (string) env('DEMO_CHAMADOS_SEGREDO', ''),

];
