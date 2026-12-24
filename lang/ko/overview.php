<?php

declare(strict_types=1);

return [
    'nav' => '개요',
    'title' => '개요',
    'actions' => [
        'title' => '확인이 필요한 항목',
        'empty' => '확인할 항목이 없어요. 모두 정상이에요.',
        'ask_admin' => '워크스페이스 관리자에게 다시 연결해 달라고 요청하세요.',
        'approvals_decide' => '게시물과 아이디어 :count개가 승인을 기다리고 있어요',
        'approvals_waiting' => '내 게시물과 아이디어 :count개가 승인 대기 중이에요',
        'disconnected_named' => '":name" 연결이 끊겨 게시물을 올릴 수 없어요.',
        'disconnected' => '채널 :count개의 연결이 끊겨 게시물을 올릴 수 없어요.',
        'failed' => '지난 7일 동안 게시물 :count개를 게시하지 못했어요.',
        'missing_images' => '앞으로 7일 안의 게시물 :count개에 이미지가 없어요.',
        'buttons' => [
            'approve' => '승인',
            'view_waiting' => '보기',
            'view_posts' => '게시물 보기',
            'add_images' => '이미지 추가',
        ],
    ],
    'pages' => [
        'title' => '내 채널',
        'engagement_hint' => '참여는 최근 28일을 이전 28일과 비교해요.',
        'empty' => '아직 연결된 채널이 없어요.',
        'empty_ask_admin' => '여기에서 채널을 보려면 워크스페이스 관리자에게 연결을 요청하세요.',
        'today' => '오늘 :time',
        'connected' => '연결됨',
        'lost' => '연결 끊김',
        'columns' => [
            'page' => '채널',
            'connection' => '연결',
            'week' => '이번 주',
            'next' => '다음 게시물',
            'until' => '예약 마지막 날',
            'engagement' => '참여',
        ],
    ],
];
