<?php

declare(strict_types=1);

return [
    'tags' => [
        'new' => 'Mới',
    ],
    'actions' => [
        'got_it' => 'Đã hiểu',
        'back' => 'Quay lại',
        'next' => 'Tiếp',
        'done' => 'Xong',
        'skip' => 'Bỏ qua',
    ],
    'progress' => ':current/:total',
    'publish' => [
        'views' => [
            'steps' => [
                'views' => [
                    'title' => 'Đổi chế độ xem',
                    'description' => 'Lên kế hoạch bài đăng theo bố cục phù hợp nhất với bạn.',
                ],
            ],
        ],
    ],
    'insights' => [
        'filters' => [
            'steps' => [
                'range' => [
                    'title' => 'Lọc theo khoảng thời gian',
                    'description' => 'Lọc dữ liệu theo những ngày gần đây hoặc theo ngày cụ thể.',
                ],
                'channels' => [
                    'title' => 'Lọc theo kênh',
                    'description' => 'Xem số liệu của một kênh hoặc so sánh nhiều kênh.',
                ],
                'labels' => [
                    'title' => 'Lọc theo nhãn',
                    'description' => 'Theo dõi một chiến dịch hoặc một loạt bài qua nhãn của chúng.',
                ],
            ],
        ],
    ],
    'mcp' => [
        'prompt' => [
            'steps' => [
                'card' => [
                    'title' => 'Bạn chưa kết nối AI nào',
                    'description' => 'Kết nối Claude hoặc ChatGPT để tạo, lên lịch và phân tích bài đăng chỉ bằng cách hỏi.',
                    'not_now' => 'Để sau',
                ],
            ],
        ],
    ],
];
