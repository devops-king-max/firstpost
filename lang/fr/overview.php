<?php

declare(strict_types=1);

return [
    'nav' => 'Vue d\'ensemble',
    'title' => 'Vue d\'ensemble',
    'actions' => [
        'title' => 'À traiter',
        'empty' => 'Rien à traiter. Tout va bien.',
        'ask_admin' => 'Demandez à un admin du workspace de le reconnecter.',
        'approvals_decide' => ':count post ou idée attend votre approbation|:count posts et idées attendent votre approbation',
        'approvals_waiting' => ':count de vos posts ou idées attend une approbation|:count de vos posts et idées attendent une approbation',
        'disconnected_named' => '« :name » est déconnecté, ses posts ne peuvent pas être publiés.',
        'disconnected' => ':count canal est déconnecté, ses posts ne peuvent pas être publiés.|:count canaux sont déconnectés, leurs posts ne peuvent pas être publiés.',
        'failed' => ':count post n\'a pas pu être publié ces 7 derniers jours.|:count posts n\'ont pas pu être publiés ces 7 derniers jours.',
        'missing_images' => ':count post prévu dans les 7 prochains jours n\'a pas d\'image.|:count posts prévus dans les 7 prochains jours n\'ont pas d\'image.',
        'buttons' => [
            'approve' => 'Approuver',
            'view_waiting' => 'Voir',
            'view_posts' => 'Voir les posts',
            'add_images' => 'Ajouter des images',
        ],
    ],
    'pages' => [
        'title' => 'Vos canaux',
        'engagement_hint' => 'L\'engagement compare les 28 derniers jours aux 28 précédents.',
        'empty' => 'Aucun canal connecté pour l\'instant.',
        'empty_ask_admin' => 'Pour voir vos canaux ici, demandez à un admin de l\'espace d\'en connecter un.',
        'today' => 'Aujourd\'hui :time',
        'connected' => 'Connectée',
        'lost' => 'Déconnectée',
        'columns' => [
            'page' => 'Canal',
            'connection' => 'Connexion',
            'week' => 'Cette semaine',
            'next' => 'Prochain post',
            'until' => 'Programmé jusqu\'au',
            'engagement' => 'Engagement',
        ],
    ],
];
