<?php

declare(strict_types=1);

return [
    'title' => 'MCP',
    'subtitle' => 'AI असिस्टेंट को वर्कस्पेस से कनेक्ट करें।',
    'copy' => 'कॉपी करें',
    'connect' => ':client जोड़ें',
    'name_label' => 'नाम',
    'url_label' => 'सर्वर URL',
    'config_label' => 'कॉन्फ़िग',
    'tabs' => [
        'connected' => 'कनेक्ट किए गए ऐप',
        'connect' => 'ऐप कनेक्ट करें',
    ],
    'connect_other' => 'कनेक्ट',
    'other_hint' => 'MCP सपोर्ट करने वाला कोई भी ऐप।',
    'other_dialog_title' => 'FirstPost को किसी दूसरे ऐप से कनेक्ट करें',
    'connected_description' => 'वे असिस्टेंट जिनसे आपने साइन इन किया है। जिनका आप अब इस्तेमाल नहीं करते, उन्हें डिस्कनेक्ट कर सकते हैं।',
    'connected_empty_title' => 'कोई ऐप कनेक्ट नहीं है',
    'connected_empty' => 'Claude, ChatGPT या कोई दूसरा ऐप कनेक्ट करें, वह यहां दिखेगा।',
    'disconnect' => 'डिस्कनेक्ट करें',
    'disconnect_title' => 'ऐप डिस्कनेक्ट करें',
    'disconnect_confirm' => 'इससे ऐप FirstPost से साइन आउट हो जाएगा। MCP फिर से इस्तेमाल करने के लिए उसे दोबारा कनेक्ट करना होगा।',
    'disconnected' => 'ऐप डिस्कनेक्ट हो गया।',
    'copied' => 'कॉपी हो गया',
    'last_used' => 'पिछला इस्तेमाल',
    'never' => 'कभी नहीं',
    'connector_name' => 'FirstPost',

    'authorize' => [
        'page_title' => 'ऐप्लिकेशन को अधिकृत करें - FirstPost',
        'app_title' => 'MCP को अधिकृत करें',
        'heading' => ':client को अधिकृत करें',
        'intro' => 'यह ऐप्लिकेशन ये कर सकेगा:',
        'intro_capability' => 'उपलब्ध MCP सुविधाओं का उपयोग।',
        'logged_in_as' => 'लॉग इन अकाउंट:',
        'workspace' => 'वर्कस्पेस:',
        'workspace_scope' => 'यह कनेक्शन केवल चुने गए वर्कस्पेस तक पहुँचेगा।',
        'permissions' => 'अनुमतियाँ:',
        'cancel' => 'रद्द करें',
        'approve' => 'अधिकृत करें',
        'approving' => 'अधिकृत हो रहा है...',
        'select_workspace' => 'वर्कस्पेस चुनें',
        'search_workspace' => 'वर्कस्पेस खोजें...',
        'no_workspace_found' => 'कोई वर्कस्पेस नहीं मिला',
        'scope_mcp_use' => 'MCP सर्वर का उपयोग',
        'error_page_title' => 'अधिकृत करना विफल - FirstPost',
        'error_title' => 'कनेक्ट नहीं हो सका',
        'error_body' => 'यह अनुमति अनुरोध अमान्य है या समाप्त हो चुका है। यह विंडो बंद करें और अपने MCP क्लाइंट से दोबारा कनेक्ट करें।',
        'error_code' => 'त्रुटि: :error',
    ],

    'other_clients_title' => 'दूसरे ऐप',

    'dialog' => [
        'title' => 'FirstPost को :client से कनेक्ट करें',
        'description' => 'लगभग एक मिनट लगता है। कनेक्ट होते ही यह पेज अपडेट हो जाएगा।',
        'open' => ':client खोलें',
        'steps' => [
            'claude' => [
                'paste' => 'URL को कनेक्टर के URL फ़ील्ड में पेस्ट करें',
                'add' => 'Add पर क्लिक करें, फिर Connect पर',
                'login' => 'FirstPost में लॉग इन करें और अपना वर्कस्पेस चुनें',
            ],
            'chatgpt' => [
                'open' => 'ChatGPT में FirstPost खोलें और Connect पर क्लिक करें',
                'login' => 'FirstPost में लॉग इन करें और अपना वर्कस्पेस चुनें',
            ],
            'other' => [
                'add' => 'अपने ऐप में कस्टम MCP सर्वर जोड़ें',
                'paste' => 'नाम और URL, या कॉन्फ़िग पेस्ट करें',
                'login' => 'FirstPost में लॉग इन करें और अपना वर्कस्पेस चुनें',
            ],
        ],
        'waiting' => 'आपके AI के कनेक्ट होने का इंतज़ार है…',
    ],
];
