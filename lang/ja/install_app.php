<?php

declare(strict_types=1);

return [
    'button' => 'アプリを追加',
    'guide' => [
        'title' => 'FirstPostをホーム画面に追加',
        'description' => 'iPhoneやiPadでFirstPostをアプリのように開くには、ホーム画面に追加します。',
        'steps' => [
            'share' => 'ブラウザの「共有」をタップします。',
            'add' => '「ホーム画面に追加」を選びます。',
            'confirm' => '「追加」をタップします。',
        ],
        'safari' => '「共有」ボタンがない場合は、このページをSafariで開いてください。',
    ],
    'android_guide' => [
        'title' => 'インストールするにはChromeでFirstPostを開いてください',
        'description' => 'このブラウザではアプリをインストールできません。スマートフォンにFirstPostを追加するには：',
        'steps' => [
            'menu' => '画面上部のメニュー（⋮）をタップします。',
            'chrome' => '「Chromeで開く」または「ブラウザで開く」を選びます。',
            'install' => 'Chromeで「アプリを追加」をタップします。',
        ],
        'installed' => 'すでに追加済みの場合は、ホーム画面からFirstPostを開いてください。',
    ],
];
