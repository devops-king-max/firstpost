<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Postingan ini perlu disetujui oleh :email. Mereka akan menerima email dengan tombol setujui; kamu tidak bisa menyetujuinya sendiri.',
    ],
    'settings' => [
        'toggle' => 'Pemberi persetujuan menyetujui sebelum terbit',
        'hint' => 'Jika aktif, setiap postingan atau jadwal (dari aplikasi, API, atau MCP) baru dikirim setelah pemberi persetujuan menyetujuinya lewat email.',
        'needs_email' => 'Isi email pemberi persetujuan di atas untuk memakai ini.',
    ],
];
