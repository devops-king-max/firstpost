<?php

declare(strict_types=1);

return [
    'nav' => 'Resumen',
    'title' => 'Resumen',
    'actions' => [
        'title' => 'Requiere tu atención',
        'empty' => 'No hay nada pendiente. Todo va bien.',
        'ask_admin' => 'Pide a un admin del workspace que lo vuelva a conectar.',
        'approvals_decide' => ':count post o idea espera tu aprobación|:count posts e ideas esperan tu aprobación',
        'approvals_waiting' => ':count de tus posts o ideas espera aprobación|:count de tus posts e ideas esperan aprobación',
        'disconnected_named' => '":name" está desconectado y sus posts no se pueden publicar.',
        'disconnected' => ':count canal está desconectado y sus posts no se pueden publicar.|:count canales están desconectados y sus posts no se pueden publicar.',
        'failed' => ':count post no se pudo publicar en los últimos 7 días.|:count posts no se pudieron publicar en los últimos 7 días.',
        'missing_images' => ':count post de los próximos 7 días no tiene imagen.|:count posts de los próximos 7 días no tienen imagen.',
        'buttons' => [
            'approve' => 'Aprobar',
            'view_waiting' => 'Ver',
            'view_posts' => 'Ver posts',
            'add_images' => 'Agregar imágenes',
        ],
    ],
    'pages' => [
        'title' => 'Tus canales',
        'engagement_hint' => 'La interacción compara los últimos 28 días con los 28 anteriores.',
        'empty' => 'Aún no hay canales conectados.',
        'empty_ask_admin' => 'Para ver tus canales aquí, pide a un admin del espacio de trabajo que conecte uno.',
        'today' => 'Hoy :time',
        'connected' => 'Conectado',
        'lost' => 'Desconectado',
        'columns' => [
            'page' => 'Canal',
            'connection' => 'Conexión',
            'week' => 'Esta semana',
            'next' => 'Próximo post',
            'until' => 'Programado hasta',
            'engagement' => 'Interacción',
        ],
    ],
];
