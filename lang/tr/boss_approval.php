<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Bu gönderinin :email tarafından onaylanması gerekiyor. Bu kişiye onay düğmeli bir e-posta gider; gönderiyi kendin onaylayamazsın.',
    ],
    'settings' => [
        'toggle' => 'Paylaşmadan önce onaylayan kişi onaylasın',
        'hint' => "Açıkken her gönderi veya zamanlama (uygulamadan, API'den ya da MCP'den) yalnızca onaylayan kişi e-postayla evet dedikten sonra gönderilir.",
        'needs_email' => 'Bunu kullanmak için yukarıda onaylayanın e-postasını gir.',
    ],
];
