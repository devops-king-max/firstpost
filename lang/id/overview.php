<?php

declare(strict_types=1);

return [
    'nav' => 'Ringkasan',
    'title' => 'Ringkasan',
    'actions' => [
        'title' => 'Perlu ditindaklanjuti',
        'empty' => 'Tidak ada yang perlu ditindaklanjuti. Semua baik.',
        'ask_admin' => 'Minta admin workspace menghubungkannya lagi.',
        'approvals_decide' => ':count postingan dan ide menunggu persetujuanmu',
        'approvals_waiting' => ':count postingan dan idemu menunggu persetujuan',
        'disconnected_named' => '":name" terputus, jadi postingannya tidak bisa terbit.',
        'disconnected' => ':count channel terputus, jadi postingannya tidak bisa terbit.',
        'failed' => ':count postingan gagal terbit dalam 7 hari terakhir.',
        'missing_images' => ':count postingan dalam 7 hari ke depan belum punya gambar.',
        'buttons' => [
            'approve' => 'Setujui',
            'view_waiting' => 'Lihat',
            'view_posts' => 'Lihat postingan',
            'add_images' => 'Tambah gambar',
        ],
    ],
    'pages' => [
        'title' => 'Channel kamu',
        'engagement_hint' => 'Interaksi membandingkan 28 hari terakhir dengan 28 hari sebelumnya.',
        'empty' => 'Belum ada channel terhubung.',
        'empty_ask_admin' => 'Agar channel muncul di sini, minta admin workspace untuk menghubungkannya.',
        'today' => 'Hari ini :time',
        'connected' => 'Terhubung',
        'lost' => 'Terputus',
        'columns' => [
            'page' => 'Channel',
            'connection' => 'Koneksi',
            'week' => 'Minggu ini',
            'next' => 'Postingan berikutnya',
            'until' => 'Terjadwal hingga',
            'engagement' => 'Interaksi',
        ],
    ],
];
