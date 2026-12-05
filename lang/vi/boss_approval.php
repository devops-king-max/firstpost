<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Bài này cần sếp (:email) duyệt. Sếp sẽ nhận email có nút duyệt, bạn không thể tự duyệt.',
        'no_requester' => 'Không tìm thấy người đã gửi bài này để duyệt.',
    ],
    'when' => [
        'queue' => 'Vào khung giờ đăng tiếp theo của kênh',
        'now' => 'Đăng ngay sau khi sếp duyệt',
    ],
    'mail' => [
        'subject' => ':name nhờ bạn duyệt một bài đăng',
        'title' => 'Có bài đăng cần bạn duyệt',
        'intro' => ':name gửi bài đăng này trong :workspace. Bài sẽ không được đăng cho đến khi bạn duyệt.',
        'channel' => 'Kênh',
        'when' => 'Thời gian đăng',
        'content' => 'Nội dung',
        'no_text' => '(Bài không có chữ)',
        'button' => 'Xem và duyệt',
        'note' => 'Link có hiệu lực 14 ngày và không cần tài khoản.',
    ],
    'decided' => [
        'subject_approved' => 'Sếp đã duyệt bài đăng của bạn',
        'subject_rejected' => 'Sếp yêu cầu sửa bài đăng của bạn',
        'feedback' => 'Góp ý của sếp',
        'open' => 'Mở FirstPost',
    ],
    'page' => [
        'title' => 'Duyệt bài đăng',
        'heading' => 'Duyệt bài đăng',
        'intro' => 'Xem bài bên dưới, rồi duyệt để đăng hoặc yêu cầu sửa.',
        'feedback_label' => 'Góp ý',
        'feedback_hint' => 'bắt buộc khi yêu cầu sửa',
        'feedback_placeholder' => 'Cần sửa gì? Người viết sẽ nhận được góp ý này.',
        'approve' => 'Duyệt bài',
        'reject' => 'Yêu cầu sửa',
        'feedback_required' => 'Hãy ghi góp ý để người viết biết cần sửa gì.',
        'already' => 'Bài này đã được xử lý hoặc link đã cũ, không còn duyệt được nữa.',
        'approved' => 'Đã duyệt. Bài sẽ đăng: :when.',
        'rejected' => 'Đã gửi lại cho người viết kèm góp ý của bạn.',
        'failed' => 'Chưa duyệt được: :message',
    ],
    'settings' => [
        'toggle' => 'Sếp duyệt trước khi đăng',
        'hint' => 'Khi bật, mọi bài đăng hoặc lên lịch (từ giao diện, API hay MCP) chỉ được gửi đi sau khi sếp duyệt qua email.',
        'needs_email' => 'Cần điền email người duyệt ở trên để dùng tính năng này.',
    ],
];
