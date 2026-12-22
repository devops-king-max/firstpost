<?php

declare(strict_types=1);

return [
    'nav' => '승인',
    'title_approver' => '게시물 승인',
    'title_staff' => '책임자 피드백',
    'subtitle_approver' => '대기 중인 항목을 검토하고 수정하고 의견을 남기세요. 승인된 항목은 해당 채널에 자동으로 예약됩니다.',
    'subtitle_staff' => '보낸 항목의 승인 결과와 피드백입니다.',
    'no_approver' => '아직 승인자가 없습니다. 설정 → 워크스페이스에서 책임자의 계정 이메일을 입력하세요.',
    'empty_approver' => '승인을 기다리는 항목이 없습니다.',
    'empty_staff' => '아직 승인 요청을 보낸 항목이 없습니다.',
    'group' => [
        'pending' => '승인 대기 중',
        'decided' => '처리 완료',
    ],
    'status' => [
        'pending' => '대기 중',
        'approved' => '승인됨',
        'rejected' => '수정 필요',
    ],
    'kind' => [
        'idea' => '아이디어',
        'post' => '게시물',
        'plan' => '콘텐츠 계획',
    ],
    'title_placeholder' => '제목',
    'feedback_placeholder' => '팀에 남길 의견이나 피드백 (반려할 때 필수)',
    'approve' => '승인하고 예약',
    'reject' => '수정 요청으로 반려',
    'edited' => '책임자가 이 콘텐츠를 수정했습니다',
    'feedback_label' => '책임자 피드백',
    'planned_for' => '예정: :time',
    'planned_passed' => '예정 시간이 지났습니다. 승인하면 채널의 다음 빈 슬롯에 들어갑니다.',
    'approve_selected' => '선택 항목 승인 (:count)',
    'select_all' => '모두 선택',
    'select' => '이 항목 선택',
    'bulk_failed' => ':count개 항목을 승인하지 못했습니다. 이유는 각 항목에 표시됩니다.',
    'plan_time_passed' => '예정 시간이 지났습니다. 승인하면 팀이 새 시간을 정할 때까지 초안으로 남습니다.',
];
