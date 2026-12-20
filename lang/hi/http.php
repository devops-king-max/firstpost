<?php

declare(strict_types=1);

return [
    'errors' => [
        'unreachable' => 'हम उस वेबसाइट तक नहीं पहुँच सके (:reason)।',
        'http_status' => 'वेबसाइट ने अनपेक्षित स्टेटस लौटाया (:status)।',
        'invalid_scheme' => 'सिर्फ़ http और https URL ही काम करते हैं।',
        'missing_host' => 'URL में होस्ट नहीं है।',
        'unresolvable_host' => 'हम होस्ट (:host) का पता नहीं लगा सके।',
        'private_network' => 'प्राइवेट नेटवर्क की ओर जाने वाले URL की अनुमति नहीं है।',
    ],
];
