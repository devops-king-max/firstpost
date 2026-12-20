<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Bu gönderinin :email tarafından onaylanması gerekiyor. Bu kişiye onay düğmeli bir e-posta gider; gönderiyi kendin onaylayamazsın.',
        'no_requester' => 'Bu gönderiyi onaya gönderen kişi bulunamadı.',
    ],
    'when' => [
        'queue' => 'Kanalın bir sonraki paylaşım saatinde',
        'now' => 'Onaylayan kişi evet der demez',
    ],
    'mail' => [
        'subject' => ':name bir gönderiyi onaylamanı istiyor',
        'title' => 'Bir gönderi onayını bekliyor',
        'intro' => ':name bu gönderiyi :workspace içinde gönderdi. Sen onaylayana kadar yayınlanmayacak.',
        'channel' => 'Kanal',
        'when' => 'Ne zaman yayınlanacak',
        'content' => 'İçerik',
        'no_text' => '(Gönderide metin yok)',
        'button' => 'İncele ve onayla',
        'note' => 'Bağlantı 14 gün geçerlidir ve hesap gerektirmez.',
    ],
    'decided' => [
        'subject_approved' => 'Gönderin onaylandı',
        'subject_rejected' => 'Gönderinde değişiklik istendi',
        'feedback' => 'Onaylayanın geri bildirimi',
        'open' => "FirstPost'u aç",
    ],
    'page' => [
        'title' => 'Gönderiyi onayla',
        'heading' => 'Gönderiyi onayla',
        'intro' => 'Aşağıdaki gönderiyi incele, ardından yayınlanması için onayla ya da değişiklik iste.',
        'feedback_label' => 'Geri bildirim',
        'feedback_hint' => 'değişiklik isterken zorunlu',
        'feedback_placeholder' => 'Ne değişmeli? Yazar bu geri bildirimi alacak.',
        'approve' => 'Onayla',
        'reject' => 'Değişiklik iste',
        'feedback_required' => 'Yazarın neyi değiştireceğini bilmesi için geri bildirim yaz.',
        'already' => 'Bu gönderi zaten işlendi ya da bağlantının süresi doldu, bu yüzden artık karar verilemez.',
        'approved' => 'Onaylandı. Gönderi yayınlanacak: :when.',
        'rejected' => 'Geri bildiriminle birlikte yazara geri gönderildi.',
        'failed' => 'Onaylanamadı: :message',
    ],
    'settings' => [
        'toggle' => 'Paylaşmadan önce onaylayan kişi onaylasın',
        'hint' => "Açıkken her gönderi veya zamanlama (uygulamadan, API'den ya da MCP'den) yalnızca onaylayan kişi e-postayla evet dedikten sonra gönderilir.",
        'needs_email' => 'Bunu kullanmak için yukarıda onaylayanın e-postasını gir.',
    ],
];
