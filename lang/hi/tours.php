<?php

declare(strict_types=1);

return [
    'tags' => [
        'new' => 'New',
    ],
    'actions' => [
        'got_it' => 'Got it',
        'back' => 'वापस',
        'next' => 'आगे',
        'done' => 'हो गया',
        'skip' => 'टूर छोड़ें',
    ],
    'progress' => ':total में से :current',
    'publish' => [
        'views' => [
            'steps' => [
                'views' => [
                    'title' => 'व्यू बदलें',
                    'description' => 'अपनी पोस्ट उस लेआउट में प्लान करें जो आपके लिए सबसे अच्छा हो।',
                ],
            ],
        ],
    ],
    'insights' => [
        'filters' => [
            'steps' => [
                'range' => [
                    'title' => 'अवधि से फ़िल्टर करें',
                    'description' => 'अपना डेटा हाल के दिनों या खास तारीखों से फ़िल्टर करें।',
                ],
                'channels' => [
                    'title' => 'चैनल से फ़िल्टर करें',
                    'description' => 'एक चैनल के आंकड़े देखें या कई चैनलों की तुलना करें।',
                ],
                'labels' => [
                    'title' => 'लेबल से फ़िल्टर करें',
                    'description' => 'लेबल के ज़रिए किसी कैंपेन या सीरीज़ पर नज़र रखें।',
                ],
            ],
        ],
    ],
    'mcp' => [
        'prompt' => [
            'steps' => [
                'card' => [
                    'title' => 'आपने अभी तक कोई AI कनेक्ट नहीं किया है',
                    'description' => 'Claude या ChatGPT कनेक्ट करें और बस कहकर अपनी पोस्ट बनाएं, शेड्यूल करें और उनका विश्लेषण करें।',
                    'not_now' => 'अभी नहीं',
                ],
            ],
        ],
    ],
];
