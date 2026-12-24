<?php

declare(strict_types=1);

return [
    'nav' => 'Visão geral',
    'title' => 'Visão geral',
    'actions' => [
        'title' => 'Precisa da sua atenção',
        'empty' => 'Nada precisa da sua atenção. Tudo certo.',
        'ask_admin' => 'Peça a um admin do workspace para reconectar.',
        'approvals_decide' => ':count post ou ideia aguarda sua aprovação|:count posts e ideias aguardam sua aprovação',
        'approvals_waiting' => ':count dos seus posts ou ideias aguarda aprovação|:count dos seus posts e ideias aguardam aprovação',
        'disconnected_named' => '":name" está desconectado, então os posts não saem.',
        'disconnected' => ':count canal está desconectado, então os posts não saem.|:count canais estão desconectados, então os posts não saem.',
        'failed' => ':count post falhou ao publicar nos últimos 7 dias.|:count posts falharam ao publicar nos últimos 7 dias.',
        'missing_images' => ':count post dos próximos 7 dias está sem imagem.|:count posts dos próximos 7 dias estão sem imagem.',
        'buttons' => [
            'approve' => 'Aprovar',
            'view_waiting' => 'Ver',
            'view_posts' => 'Ver posts',
            'add_images' => 'Adicionar imagens',
        ],
    ],
    'pages' => [
        'title' => 'Seus canais',
        'engagement_hint' => 'O engajamento compara os últimos 28 dias com os 28 anteriores.',
        'empty' => 'Nenhum canal conectado ainda.',
        'empty_ask_admin' => 'Para ver seus canais aqui, peça a um admin do workspace para conectar um.',
        'today' => 'Hoje :time',
        'connected' => 'Conectado',
        'lost' => 'Desconectado',
        'columns' => [
            'page' => 'Canal',
            'connection' => 'Conexão',
            'week' => 'Nesta semana',
            'next' => 'Próximo post',
            'until' => 'Agendado até',
            'engagement' => 'Engajamento',
        ],
    ],
];
