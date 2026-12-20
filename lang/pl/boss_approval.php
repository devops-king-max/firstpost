<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Ten post wymaga zatwierdzenia przez :email. Ta osoba dostanie e-mail z przyciskiem zatwierdzenia; nie możesz zatwierdzić go samodzielnie.',
        'no_requester' => 'Nie znaleziono osoby, która wysłała ten post do zatwierdzenia.',
    ],
    'when' => [
        'queue' => 'W najbliższym terminie publikacji kanału',
        'now' => 'Zaraz po zatwierdzeniu',
    ],
    'mail' => [
        'subject' => ':name prosi o zatwierdzenie posta',
        'title' => 'Post czeka na Twoje zatwierdzenie',
        'intro' => ':name przesyła ten post z :workspace. Nie zostanie opublikowany, dopóki go nie zatwierdzisz.',
        'channel' => 'Kanał',
        'when' => 'Kiedy zostanie opublikowany',
        'content' => 'Treść',
        'no_text' => '(Post nie ma tekstu)',
        'button' => 'Przejrzyj i zatwierdź',
        'note' => 'Link działa przez 14 dni i nie wymaga konta.',
    ],
    'decided' => [
        'subject_approved' => 'Twój post został zatwierdzony',
        'subject_rejected' => 'Twój post wymaga zmian',
        'feedback' => 'Uwagi osoby zatwierdzającej',
        'open' => 'Otwórz FirstPost',
    ],
    'page' => [
        'title' => 'Zatwierdź post',
        'heading' => 'Zatwierdź post',
        'intro' => 'Przejrzyj post poniżej, a następnie zatwierdź go do publikacji lub poproś o zmiany.',
        'feedback_label' => 'Uwagi',
        'feedback_hint' => 'wymagane przy prośbie o zmiany',
        'feedback_placeholder' => 'Co należy zmienić? Autor otrzyma te uwagi.',
        'approve' => 'Zatwierdź',
        'reject' => 'Poproś o zmiany',
        'feedback_required' => 'Napisz uwagi, żeby autor wiedział, co zmienić.',
        'already' => 'Ten post został już rozpatrzony lub link wygasł, więc nie można już podjąć decyzji.',
        'approved' => 'Zatwierdzono. Post zostanie opublikowany: :when.',
        'rejected' => 'Odesłano do autora z Twoimi uwagami.',
        'failed' => 'Nie udało się zatwierdzić: :message',
    ],
    'settings' => [
        'toggle' => 'Publikacja dopiero po zatwierdzeniu',
        'hint' => 'Gdy włączone, każdy post lub zaplanowanie (z aplikacji, API lub MCP) zostaje wysłane dopiero po zatwierdzeniu e-mailem przez osobę zatwierdzającą.',
        'needs_email' => 'Aby z tego korzystać, ustaw powyżej e-mail osoby zatwierdzającej.',
    ],
];
