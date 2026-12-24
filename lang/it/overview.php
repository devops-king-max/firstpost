<?php

declare(strict_types=1);

return [
    'nav' => 'Panoramica',
    'title' => 'Panoramica',
    'actions' => [
        'title' => 'Da gestire',
        'empty' => 'Niente da gestire. Va tutto bene.',
        'ask_admin' => 'Chiedi a un admin del workspace di ricollegarlo.',
        'approvals_decide' => ':count post o idea aspetta la tua approvazione|:count post e idee aspettano la tua approvazione',
        'approvals_waiting' => ':count dei tuoi post o idee aspetta l\'approvazione|:count dei tuoi post e idee aspettano l\'approvazione',
        'disconnected_named' => '":name" è scollegato, quindi i suoi post non possono uscire.',
        'disconnected' => ':count canale è scollegato, quindi i suoi post non possono uscire.|:count canali sono scollegati, quindi i loro post non possono uscire.',
        'failed' => ':count post non è stato pubblicato negli ultimi 7 giorni.|:count post non sono stati pubblicati negli ultimi 7 giorni.',
        'missing_images' => ':count post dei prossimi 7 giorni non ha un\'immagine.|:count post dei prossimi 7 giorni non hanno un\'immagine.',
        'buttons' => [
            'approve' => 'Approva',
            'view_waiting' => 'Vedi',
            'view_posts' => 'Vedi i post',
            'add_images' => 'Aggiungi immagini',
        ],
    ],
    'pages' => [
        'title' => 'I tuoi canali',
        'engagement_hint' => 'L\'engagement confronta gli ultimi 28 giorni con i 28 precedenti.',
        'empty' => 'Nessun canale collegato.',
        'empty_ask_admin' => 'Per vedere qui i tuoi canali, chiedi a un admin del workspace di collegarne uno.',
        'today' => 'Oggi :time',
        'connected' => 'Collegato',
        'lost' => 'Scollegato',
        'columns' => [
            'page' => 'Canale',
            'connection' => 'Connessione',
            'week' => 'Questa settimana',
            'next' => 'Prossimo post',
            'until' => 'Programmato fino a',
            'engagement' => 'Engagement',
        ],
    ],
];
