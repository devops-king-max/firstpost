<?php

declare(strict_types=1);

return [
    'nav' => 'Overzicht',
    'title' => 'Overzicht',
    'actions' => [
        'title' => 'Aandacht nodig',
        'empty' => 'Niets vraagt je aandacht. Alles gaat goed.',
        'ask_admin' => 'Vraag een workspace-admin om opnieuw te verbinden.',
        'approvals_decide' => ':count post of idee wacht op je goedkeuring|:count posts en ideeën wachten op je goedkeuring',
        'approvals_waiting' => ':count van je posts of ideeën wacht op goedkeuring|:count van je posts en ideeën wachten op goedkeuring',
        'disconnected_named' => '":name" is losgekoppeld, dus de posts gaan niet live.',
        'disconnected' => ':count kanaal is losgekoppeld, dus de posts gaan niet live.|:count kanalen zijn losgekoppeld, dus de posts gaan niet live.',
        'failed' => ':count post is de afgelopen 7 dagen niet gepubliceerd.|:count posts zijn de afgelopen 7 dagen niet gepubliceerd.',
        'missing_images' => ':count post van de komende 7 dagen heeft geen afbeelding.|:count posts van de komende 7 dagen hebben geen afbeelding.',
        'buttons' => [
            'approve' => 'Goedkeuren',
            'view_waiting' => 'Bekijken',
            'view_posts' => 'Posts bekijken',
            'add_images' => 'Afbeeldingen toevoegen',
        ],
    ],
    'pages' => [
        'title' => 'Je kanalen',
        'engagement_hint' => 'Engagement vergelijkt de laatste 28 dagen met de 28 ervoor.',
        'empty' => 'Nog geen kanalen verbonden.',
        'empty_ask_admin' => 'Vraag een workspace-beheerder een kanaal te koppelen om het hier te zien.',
        'today' => 'Vandaag :time',
        'connected' => 'Verbonden',
        'lost' => 'Losgekoppeld',
        'columns' => [
            'page' => 'Kanaal',
            'connection' => 'Verbinding',
            'week' => 'Deze week',
            'next' => 'Volgende post',
            'until' => 'Gepland t/m',
            'engagement' => 'Engagement',
        ],
    ],
];
