<?php

declare(strict_types=1);

return [
    'nav' => 'Onaylar',
    'title_approver' => 'Gönderileri onayla',
    'title_staff' => 'Yöneticiden geri bildirim',
    'subtitle_approver' => 'Bekleyenleri incele, düzenle ve yorum yap. Onaylananlar kanallarında otomatik olarak zamanlanır.',
    'subtitle_staff' => 'Gönderdiklerinin onay sonucu ve geri bildirimi.',
    'no_approver' => "Henüz onaylayan kimse yok. Ayarlar → Workspace'e git ve yöneticinin hesap e-postasını gir.",
    'empty_approver' => 'Onayını bekleyen bir şey yok.',
    'empty_staff' => 'Henüz onaya bir şey göndermedin.',
    'group' => [
        'pending' => 'Onay bekliyor',
        'decided' => 'Karara bağlandı',
    ],
    'status' => [
        'pending' => 'Bekliyor',
        'approved' => 'Onaylandı',
        'rejected' => 'Değişiklik gerekli',
    ],
    'kind' => [
        'idea' => 'Fikir',
        'post' => 'Gönderi',
        'plan' => 'İçerik planı',
    ],
    'title_placeholder' => 'Başlık',
    'feedback_placeholder' => 'Ekip için yorum veya geri bildirim (geri gönderirken zorunlu)',
    'approve' => 'Onayla ve zamanla',
    'reject' => 'Değişiklik için geri gönder',
    'edited' => 'Yönetici bu içeriği düzenledi',
    'feedback_label' => 'Yönetici geri bildirimi',
    'planned_for' => 'Planlanan: :time',
    'planned_passed' => 'Planlanan zaman geçti. Onaylarsanız gönderi kanalın bir sonraki boş zaman dilimine alınır.',
    'approve_selected' => 'Seçilenleri onayla (:count)',
    'select_all' => 'Tümünü seç',
    'select' => 'Bu öğeyi seç',
    'bulk_failed' => ':count öğe onaylanamadı. Nedeni her öğenin üzerinde yazıyor.',
    'plan_time_passed' => 'Planlanan saat geçti. Onaylarsan gönderi, ekip yeni bir saat belirleyene kadar taslak olarak kalır.',
];
