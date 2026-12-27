<?php

declare(strict_types=1);

return [
    'button' => 'Install app',
    'guide' => [
        'title' => 'Add FirstPost to your Home Screen',
        'description' => 'To open FirstPost like an app on your iPhone or iPad, add it to your Home Screen:',
        'steps' => [
            'share' => 'Tap Share in your browser.',
            'add' => 'Choose Add to Home Screen.',
            'confirm' => 'Tap Add.',
        ],
        'safari' => 'No Share button? Open this page in Safari.',
    ],
    'android_guide' => [
        'title' => 'Open FirstPost in Chrome to install it',
        'description' => 'This browser can’t install apps. To install FirstPost on your phone:',
        'steps' => [
            'menu' => 'Tap the menu (⋮) at the top of the screen.',
            'chrome' => 'Choose Open in Chrome or Open in browser.',
            'install' => 'In Chrome, tap Install app.',
        ],
        'installed' => 'Already installed? Open FirstPost from your home screen.',
    ],
];
