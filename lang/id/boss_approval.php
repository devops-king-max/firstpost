<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Postingan ini perlu disetujui oleh :email. Mereka akan menerima email dengan tombol setujui; kamu tidak bisa menyetujuinya sendiri.',
        'no_requester' => 'Orang yang mengirim postingan ini untuk disetujui tidak ditemukan.',
    ],
    'when' => [
        'queue' => 'Di slot posting berikutnya channel ini',
        'now' => 'Segera setelah pemberi persetujuan menyetujui',
    ],
    'mail' => [
        'subject' => ':name memintamu menyetujui sebuah postingan',
        'title' => 'Sebuah postingan perlu persetujuanmu',
        'intro' => ':name mengirim postingan ini di :workspace. Postingan tidak akan terbit sampai kamu menyetujuinya.',
        'channel' => 'Channel',
        'when' => 'Kapan terbit',
        'content' => 'Konten',
        'no_text' => '(Postingan ini tidak punya teks)',
        'button' => 'Tinjau dan setujui',
        'note' => 'Tautan ini berlaku 14 hari dan tidak perlu akun.',
    ],
    'decided' => [
        'subject_approved' => 'Postinganmu disetujui',
        'subject_rejected' => 'Ada permintaan perubahan pada postinganmu',
        'feedback' => 'Masukan pemberi persetujuan',
        'open' => 'Buka FirstPost',
    ],
    'page' => [
        'title' => 'Setujui postingan',
        'heading' => 'Setujui postingan',
        'intro' => 'Tinjau postingan di bawah, lalu setujui agar terbit atau minta perubahan.',
        'feedback_label' => 'Masukan',
        'feedback_hint' => 'wajib saat meminta perubahan',
        'feedback_placeholder' => 'Apa yang perlu diubah? Penulis akan menerima masukan ini.',
        'approve' => 'Setujui',
        'reject' => 'Minta perubahan',
        'feedback_required' => 'Tulis masukan agar penulis tahu apa yang perlu diubah.',
        'already' => 'Postingan ini sudah ditangani atau tautannya sudah kedaluwarsa, jadi tidak bisa diputuskan lagi.',
        'approved' => 'Disetujui. Postingan terbit: :when.',
        'rejected' => 'Dikembalikan ke penulis beserta masukanmu.',
        'failed' => 'Tidak bisa menyetujui: :message',
    ],
    'settings' => [
        'toggle' => 'Pemberi persetujuan menyetujui sebelum terbit',
        'hint' => 'Jika aktif, setiap postingan atau jadwal (dari aplikasi, API, atau MCP) baru dikirim setelah pemberi persetujuan menyetujuinya lewat email.',
        'needs_email' => 'Isi email pemberi persetujuan di atas untuk memakai ini.',
    ],
];
