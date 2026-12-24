<?php

declare(strict_types=1);

return [
    'nav' => 'Genel bakış',
    'title' => 'Genel bakış',
    'actions' => [
        'title' => 'İlgilenmen gerekenler',
        'empty' => 'İlgilenmen gereken bir şey yok. Her şey yolunda.',
        'ask_admin' => 'Workspace yöneticisinden yeniden bağlamasını iste.',
        'approvals_decide' => ':count gönderi ve fikir onayını bekliyor',
        'approvals_waiting' => ':count gönderin ve fikrin onay bekliyor',
        'disconnected_named' => '":name" bağlantısı kesik, bu yüzden gönderiler yayınlanamıyor.',
        'disconnected' => ':count kanalın bağlantısı kesik, bu yüzden gönderiler yayınlanamıyor.',
        'failed' => 'Son 7 günde :count gönderi yayınlanamadı.',
        'missing_images' => 'Önümüzdeki 7 günün :count gönderisinde görsel yok.',
        'buttons' => [
            'approve' => 'Onayla',
            'view_waiting' => 'Görüntüle',
            'view_posts' => 'Gönderileri gör',
            'add_images' => 'Görsel ekle',
        ],
    ],
    'pages' => [
        'title' => 'Kanalların',
        'engagement_hint' => 'Etkileşim, son 28 günü önceki 28 günle karşılaştırır.',
        'empty' => 'Henüz bağlı kanal yok.',
        'empty_ask_admin' => 'Kanalları burada görmek için bir çalışma alanı yöneticisinden bir kanal bağlamasını iste.',
        'today' => 'Bugün :time',
        'connected' => 'Bağlı',
        'lost' => 'Bağlantı kesik',
        'columns' => [
            'page' => 'Kanal',
            'connection' => 'Bağlantı',
            'week' => 'Bu hafta',
            'next' => 'Sıradaki gönderi',
            'until' => 'Planlanan son gün',
            'engagement' => 'Etkileşim',
        ],
    ],
];
