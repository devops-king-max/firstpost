<?php

declare(strict_types=1);

return [
    'title' => 'MCP',
    'subtitle' => 'Connect AI assistants to your workspace.',
    'copy' => 'Copy',
    'connect' => 'Connect :client',
    'name_label' => 'Name',
    'url_label' => 'Server URL',
    'config_label' => 'Config',
    'tabs' => [
        'connected' => 'Connected apps',
        'connect' => 'Connect an app',
    ],
    'connect_other' => 'Connect',
    'other_hint' => 'Any app that supports MCP.',
    'other_dialog_title' => 'Connect FirstPost to another app',
    'connected_description' => 'Assistants you\'ve signed in with. You can disconnect any you no longer use.',
    'connected_empty_title' => 'No connected apps',
    'connected_empty' => 'Connect Claude, ChatGPT or another app to see it here.',
    'disconnect' => 'Disconnect',
    'disconnect_title' => 'Disconnect app',
    'disconnect_confirm' => 'This signs the app out of FirstPost. It will need to reconnect before it can use MCP again.',
    'disconnected' => 'App disconnected.',
    'copied' => 'Copied',
    'last_used' => 'Last used',
    'never' => 'Never',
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

    'other_clients_title' => 'Other apps',

    'dialog' => [
        'title' => 'Connect FirstPost to :client',
        'description' => 'Takes about a minute. This page updates as soon as you\'re connected.',
        'open' => 'Open :client',
        'steps' => [
            'claude' => [
                'paste' => 'Paste the URL into the connector\'s URL field',
                'add' => 'Click Add, then Connect',
                'login' => 'Log in to FirstPost and pick your workspace',
            ],
            'chatgpt' => [
                'open' => 'Open FirstPost in ChatGPT and click Connect',
                'login' => 'Log in to FirstPost and pick your workspace',
            ],
            'other' => [
                'add' => 'Add a custom MCP server in your app',
                'paste' => 'Paste the name and URL, or the config',
                'login' => 'Log in to FirstPost and pick your workspace',
            ],
        ],
        'waiting' => 'Waiting for your AI to connect…',
    ],
];
