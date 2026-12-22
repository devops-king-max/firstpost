<?php

declare(strict_types=1);

return [
    'nav' => '审批',
    'title_approver' => '审批帖子',
    'title_staff' => '负责人的反馈',
    'subtitle_approver' => '审阅、编辑并评论待审批的内容。通过后会自动排期到对应频道。',
    'subtitle_staff' => '你提交内容的审批结果和反馈。',
    'no_approver' => '还没有审批人。前往 设置 → 工作区，填写负责人的账号邮箱。',
    'empty_approver' => '没有等待你审批的内容。',
    'empty_staff' => '你还没有提交任何内容审批。',
    'group' => [
        'pending' => '等待审批',
        'decided' => '已处理',
    ],
    'status' => [
        'pending' => '待审批',
        'approved' => '已通过',
        'rejected' => '需修改',
    ],
    'kind' => [
        'idea' => '创意',
        'post' => '帖子',
        'plan' => '内容计划',
    ],
    'title_placeholder' => '标题',
    'feedback_placeholder' => '给团队的评论或反馈（退回修改时必填）',
    'approve' => '通过并排期',
    'reject' => '退回修改',
    'edited' => '负责人编辑过此内容',
    'feedback_label' => '负责人反馈',
    'planned_for' => '计划于 :time',
    'planned_passed' => '计划时间已过。批准后，帖子将排入该频道下一个空闲时段。',
    'approve_selected' => '通过所选 (:count)',
    'select_all' => '全选',
    'select' => '选择此项',
    'bulk_failed' => '有 :count 项未能通过。原因显示在各项中。',
    'plan_time_passed' => '计划时间已过。通过后，帖子会保留为草稿，直到团队设置新的时间。',
];
