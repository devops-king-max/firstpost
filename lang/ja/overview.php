<?php

declare(strict_types=1);

return [
    'nav' => '概要',
    'title' => '概要',
    'actions' => [
        'title' => '対応が必要な項目',
        'empty' => '対応が必要な項目はありません。順調です。',
        'ask_admin' => 'ワークスペースの管理者に再接続を依頼してください。',
        'approvals_decide' => ':count 件の投稿とアイデアがあなたの承認を待っています',
        'approvals_waiting' => ':count 件のあなたの投稿とアイデアが承認待ちです',
        'disconnected_named' => '「:name」の接続が切れているため、投稿できません。',
        'disconnected' => ':count 件のチャンネルの接続が切れているため、投稿できません。',
        'failed' => '過去7日間に :count 件の投稿が公開できませんでした。',
        'missing_images' => '今後7日間の :count 件の投稿に画像がありません。',
        'buttons' => [
            'approve' => '承認',
            'view_waiting' => '確認',
            'view_posts' => '投稿を見る',
            'add_images' => '画像を追加',
        ],
    ],
    'pages' => [
        'title' => 'チャンネル一覧',
        'engagement_hint' => 'エンゲージメントは直近28日間とその前の28日間の比較です。',
        'empty' => '接続されたチャンネルはまだありません。',
        'empty_ask_admin' => 'ここにチャンネルを表示するには、ワークスペースの管理者に接続を依頼してください。',
        'today' => '今日 :time',
        'connected' => '接続中',
        'lost' => '切断',
        'columns' => [
            'page' => 'チャンネル',
            'connection' => '接続',
            'week' => '今週',
            'next' => '次の投稿',
            'until' => '予約の最終日',
            'engagement' => 'エンゲージメント',
        ],
    ],
];
