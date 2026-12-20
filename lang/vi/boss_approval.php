<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Bài này cần sếp (:email) duyệt. Sếp sẽ nhận email có nút duyệt, bạn không thể tự duyệt.',
    ],
    'settings' => [
        'toggle' => 'Sếp duyệt trước khi đăng',
        'hint' => 'Khi bật, mọi bài đăng hoặc lên lịch (từ giao diện, API hay MCP) chỉ được gửi đi sau khi sếp duyệt qua email.',
        'needs_email' => 'Cần điền email người duyệt ở trên để dùng tính năng này.',
    ],
];
