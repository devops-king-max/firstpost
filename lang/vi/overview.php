<?php

declare(strict_types=1);

return [
    'nav' => 'Tổng quan',
    'title' => 'Tổng quan',
    'actions' => [
        'title' => 'Cần xử lý',
        'empty' => 'Không có việc nào cần xử lý. Mọi thứ đang ổn.',
        'ask_admin' => 'Hãy nhờ quản trị viên không gian làm việc kết nối lại.',
        'approvals_decide' => ':count bài và ý tưởng đang chờ bạn duyệt|:count bài và ý tưởng đang chờ bạn duyệt',
        'approvals_waiting' => ':count bài và ý tưởng của bạn đang chờ duyệt|:count bài và ý tưởng của bạn đang chờ duyệt',
        'disconnected_named' => 'Kênh ":name" mất kết nối nên không đăng được bài.',
        'disconnected' => ':count kênh mất kết nối nên không đăng được bài.|:count kênh mất kết nối nên không đăng được bài.',
        'failed' => ':count bài đăng lỗi trong 7 ngày qua.|:count bài đăng lỗi trong 7 ngày qua.',
        'missing_images' => ':count bài sẽ đăng trong 7 ngày tới chưa có ảnh.|:count bài sẽ đăng trong 7 ngày tới chưa có ảnh.',
        'buttons' => [
            'approve' => 'Duyệt',
            'view_waiting' => 'Xem',
            'view_posts' => 'Xem bài',
            'add_images' => 'Thêm ảnh',
        ],
    ],
    'pages' => [
        'title' => 'Các kênh',
        'engagement_hint' => 'Tương tác so 28 ngày qua với 28 ngày trước đó.',
        'empty' => 'Chưa kết nối kênh nào.',
        'empty_ask_admin' => 'Để thấy kênh ở đây, hãy nhờ quản trị viên không gian làm việc kết nối.',
        'today' => 'Hôm nay :time',
        'connected' => 'Tốt',
        'lost' => 'Mất kết nối',
        'columns' => [
            'page' => 'Kênh',
            'connection' => 'Kết nối',
            'week' => 'Tuần này',
            'next' => 'Bài kế tiếp',
            'until' => 'Còn lịch đến',
            'engagement' => 'Tương tác',
        ],
    ],
];
