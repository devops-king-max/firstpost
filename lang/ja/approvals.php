<?php

declare(strict_types=1);

return [
    'nav' => '承認',
    'title_approver' => '投稿を承認',
    'title_staff' => '承認者からのフィードバック',
    'subtitle_approver' => '承認待ちの内容を確認、編集、コメントできます。承認したものは各チャンネルに自動で予約されます。',
    'subtitle_staff' => '送信した内容の承認結果とフィードバックです。',
    'no_approver' => '承認者がまだいません。設定 → ワークスペースで承認者のアカウントのメールアドレスを入力してください。',
    'empty_approver' => '承認待ちのものはありません。',
    'empty_staff' => 'まだ何も承認に送っていません。',
    'group' => [
        'pending' => '承認待ち',
        'decided' => '判断済み',
    ],
    'status' => [
        'pending' => '保留中',
        'approved' => '承認済み',
        'rejected' => '要修正',
    ],
    'kind' => [
        'idea' => 'アイデア',
        'post' => '投稿',
        'plan' => 'コンテンツプラン',
    ],
    'title_placeholder' => 'タイトル',
    'feedback_placeholder' => 'チームへのコメントやフィードバック（差し戻す場合は必須）',
    'approve' => '承認して予約',
    'reject' => '修正を依頼',
    'edited' => '承認者がこの内容を編集しました',
    'feedback_label' => '承認者のフィードバック',
    'planned_for' => '予定: :time',
    'planned_passed' => '予定日時を過ぎています。承認すると、チャンネルの次の空き枠に入ります。',
    'approve_selected' => '選択した項目を承認 (:count)',
    'select_all' => 'すべて選択',
    'select' => 'この項目を選択',
    'bulk_failed' => ':count件を承認できませんでした。理由は各項目に表示されています。',
    'plan_time_passed' => '予定時刻を過ぎています。承認すると、チームが新しい時刻を設定するまで下書きのままになります。',
];
