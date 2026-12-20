<?php

declare(strict_types=1);

return [
    'bluesky' => [
        'title' => 'Bluesky कनेक्ट करें',
        'description' => 'कनेक्ट करने के लिए अपनी लॉगिन जानकारी डालें',
        'email' => 'हैंडल या ईमेल',
        'email_placeholder' => 'yourhandle.bsky.social',
        'app_password' => 'ऐप पासवर्ड',
        'app_password_placeholder' => 'xxxx-xxxx-xxxx-xxxx',
        'app_password_hint' => 'सुरक्षा के लिए <strong>ऐप पासवर्ड</strong> इस्तेमाल करें। इसे <a href="https://bsky.app/settings/app-passwords" target="_blank" class="underline">bsky.app/settings</a> पर बनाएं।',
        'submit' => 'Bluesky कनेक्ट करें',
        'submitting' => 'कनेक्ट हो रहा है...',
        'invalid_credentials' => 'लॉगिन जानकारी गलत है।',
        'connection_error' => 'Bluesky से कनेक्ट करने में गड़बड़ी हुई। फिर से कोशिश करें।',
    ],

    'mastodon' => [
        'title' => 'Mastodon कनेक्ट करें',
        'description' => 'अपना Mastodon इंस्टेंस डालें',
        'instance_url' => 'इंस्टेंस URL',
        'instance_placeholder' => 'https://mastodon.social',
        'instance_hint' => 'जैसे: mastodon.social या techhub.social।',
        'submit' => 'Mastodon के साथ जारी रखें',
        'submitting' => 'कनेक्ट हो रहा है...',
        'instance_unreachable' => 'इस Mastodon इंस्टेंस से कनेक्ट नहीं हो सका।',
        'connection_error' => 'Mastodon इंस्टेंस से कनेक्ट करने में गड़बड़ी हुई।',
    ],

    'telegram' => [
        'title' => 'Telegram कनेक्ट करें',
        'description' => 'कोई चैनल या ग्रुप जोड़ें',
        'steps' => 'स्टेप',
        'step_admin' => ':bot को अपने Telegram चैनल या ग्रुप में एडमिन के रूप में जोड़ें।',
        'open_bot' => 'Telegram में खोलें',
        'step_command' => 'चैनल या ग्रुप में यह कमांड पोस्ट करें:',
        'waiting' => 'चैनल के कनेक्ट होने का इंतज़ार है…',
        'copy_command' => 'कमांड कॉपी करें',
        'expired' => 'इस कमांड की समय-सीमा खत्म हो गई है। फिर से कोशिश करने के लिए नई कमांड बनाएं।',
        'new_command' => 'नई कमांड बनाएं',
        'error_generic' => 'कनेक्शन शुरू नहीं हो सका। फिर से कोशिश करें।',
        'network_taken' => 'इस वर्कस्पेस में पहले से एक Telegram चैनल कनेक्ट है। पहले उसे डिस्कनेक्ट करें।',
        'wrong_chat' => 'कमांड उसी चैनल में पोस्ट करें जिसे आप फिर से कनेक्ट कर रहे हैं।',
        'busy' => 'एक और कनेक्शन अभी पूरा हो रहा है। थोड़ी देर में कमांड फिर से पोस्ट करें।',
        'help' => [
            'channel_admins' => 'चैनल में एडमिन जोड़ें',
            'group_admins' => 'ग्रुप में एडमिन जोड़ें',
            'bot_privacy' => 'ग्रुप में बॉट क्या पढ़ सकते हैं',
        ],
    ],

    'instagram_connect' => [
        'title' => 'आप अपना Instagram खाता कैसे कनेक्ट करना चाहते हैं?',
        'description' => 'सुविधाएं आपके Instagram खाते के टाइप और आपके चुने कनेक्शन पर निर्भर करती हैं।',
        'professional_title' => 'प्रोफ़ेशनल',
        'professional_types' => '(बिज़नेस और क्रिएटर)',
        'facebook_types' => '(Facebook पेज से जुड़ा)',
        'badge' => 'अपने-आप पोस्टिंग',
        'features' => [
            'automatic' => [
                'title' => 'अपने-आप पोस्टिंग',
                'description' => 'आप शेड्यूल करें, पोस्ट हम करेंगे',
            ],
            'metrics' => [
                'title' => 'भेजी गई पोस्ट के आंकड़े',
                'description' => 'पुरानी पोस्ट का प्रदर्शन देखें',
            ],
            'music' => [
                'title' => 'रील्स पर म्यूज़िक',
                'description' => 'Instagram की लाइब्रेरी से कोई ट्रैक जोड़ें',
            ],
        ],
        'connect' => 'Instagram से कनेक्ट करें',
        'convert_hint' => 'ज़रूरत होने पर Instagram आपको आसानी से प्रोफ़ेशनल खाते में बदलने के लिए कहेगा।',
        'help' => [
            'account_type' => 'अपने Instagram खाते का टाइप पता करें',
            'convert' => 'अपने Instagram खाते को प्रोफ़ेशनल खाते में बदलें',
        ],
    ],

    'instagram_facebook_requirements' => [
        'title' => 'Facebook के ज़रिए Instagram कनेक्ट करें',
        'subtitle' => 'आपको ये बातें पता होनी चाहिए 👇',
        'heading' => 'ज़रूरतें',
        'items' => [
            'account_type' => [
                'lead' => 'बिज़नेस या क्रिएटर',
                'rest' => 'Instagram, निजी Instagram प्रोफ़ाइल नहीं।',
            ],
            'page' => [
                'lead' => 'Facebook पेज से जुड़ा हो,',
                'rest' => 'Facebook प्रोफ़ाइल से नहीं। Meta पर Instagram को Facebook से जोड़ना है?',
            ],
            'admin' => [
                'lead' => 'Facebook पेज एडमिन के रूप में लॉग इन हों',
                'rest' => '“पूरे कंट्रोल” के साथ।',
            ],
            'permissions' => [
                'lead' => 'सभी पेज और Instagram खातों के लिए सभी अनुमतियां चुनी हों',
                'rest' => 'कनेक्ट करते समय, उनके लिए भी जिन्हें आप FirstPost से कनेक्ट नहीं करेंगे।',
            ],
        ],
        'learn_how' => 'तरीका जानें।',
        'note' => 'इनमें से कोई भी शर्त पूरी न होने पर कनेक्शन काम नहीं करेगा।',
        'connect' => 'Facebook के ज़रिए कनेक्ट करें',
    ],

    'flash' => [
        'disconnected_paused_repurposes' => 'खाता डिस्कनेक्ट हो गया। :count ऑटोमेशन रोका गया।|खाता डिस्कनेक्ट हो गया। :count ऑटोमेशन रोके गए।',
        'disconnected' => 'खाता डिस्कनेक्ट हो गया!',
        'session_expired' => 'सेशन खत्म हो गया। फिर से कोशिश करें।',
        'workspace_not_found' => 'वर्कस्पेस नहीं मिला।',
        'already_connected' => 'यह प्लेटफ़ॉर्म पहले से कनेक्ट है।',
        'no_youtube_channels' => 'कोई YouTube चैनल नहीं मिला। पहले एक चैनल बनाएं।',
    ],

    'connect' => [
        'label' => 'चैनल कनेक्ट करें',
        'close' => 'बंद करें',
        'title_single' => 'अपना खाता कनेक्ट करें',
        'title_select' => 'खाते चुनें',
        'subtitle_single' => 'वह खाता चुनें जिस पर FirstPost :network पर पब्लिश करेगा।',
        'subtitle_select' => 'वे खाते चुनें जिन पर FirstPost :network पर पब्लिश करेगा।',
        'selected' => ':count चुने गए',
        'select_all' => 'सभी चुनें',
        'connected' => 'कनेक्टेड',
        'all_connected' => 'आपके सभी :network खाते पहले से कनेक्ट हैं।',
        'finish' => 'कनेक्शन पूरा करें',
        'switch' => [
            'button' => 'खाता बदलें',
            'button_short' => 'बदलें',
            'title' => 'कोई दूसरा खाता कनेक्ट करें',
            'description' => ':site पर जाकर अपने मनचाहे खाते पर स्विच करें, फिर नीचे “:network से कनेक्ट करें” पर क्लिक करें।',
            'connect' => ':network कनेक्ट करें',
        ],
        'types' => [
            'profile' => 'प्रोफ़ाइल',
            'page' => 'पेज',
            'channel' => 'चैनल',
            'location' => 'लोकेशन',
            'server' => 'सर्वर',
        ],
        'help' => [
            'label' => 'मदद चाहिए',
            'missing' => 'कोई खाता नहीं दिख रहा? देखें कि आप उसे मैनेज करते हैं, फिर दोबारा कोशिश करें और सभी अनुमतियां दें।',
        ],
        'states' => [
            'cancelled' => [
                'title' => 'कनेक्शन रद्द हो गया',
                'description' => 'कुछ भी कनेक्ट नहीं हुआ। जब चाहें फिर से कोशिश कर सकते हैं।',
            ],
            'missing_permission' => [
                'title' => 'अनुमति चाहिए',
                'description' => 'आपकी पोस्ट पब्लिश करने के लिए FirstPost को अनुमति चाहिए। फिर से कनेक्ट करें और वह अनुमति चुनी रहने दें।',
            ],
            'expired' => [
                'title' => 'इस कनेक्शन की समय-सीमा खत्म हो गई',
                'description' => 'आपकी सुरक्षा के लिए कनेक्शन 15 मिनट बाद खत्म हो जाता है। अपना खाता कनेक्ट करने के लिए फिर से शुरू करें।',
            ],
            'error' => [
                'title' => 'कनेक्ट नहीं हो सका',
            ],
        ],
        'actions' => [
            'try_again' => 'दोबारा आज़माएं',
            'back' => 'वापस',
            'connect_again' => 'फिर कनेक्ट करें',
            'start_again' => 'फिर से शुरू करें',
        ],
        'errors' => [
            'bluesky_email_unconfirmed' => 'Bluesky सेटिंग में अपने ईमेल की पुष्टि करें, फिर अपना खाता फिर से कनेक्ट करें। वीडियो पब्लिश करने के लिए FirstPost को पुष्टि किया हुआ ईमेल चाहिए।',
            'error_connecting' => 'खाता कनेक्ट करने में गड़बड़ी हुई। फिर से कोशिश करें।',
            'network_taken' => 'इस वर्कस्पेस में इस नेटवर्क का एक खाता पहले से है। पहले उसे डिस्कनेक्ट करें।',
            'wrong_account' => 'यह कोई दूसरा खाता है। उसी खाते को अनुमति दें जिसे आप फिर से कनेक्ट कर रहे हैं।',
            'all_connected' => 'इस लॉगिन के सभी खाते पहले से कनेक्ट हैं।',
            'identity_connected' => 'यह खाता पहले से कनेक्ट है।',
            'busy' => 'एक और कनेक्शन अभी पूरा हो रहा है। थोड़ी देर में फिर से कोशिश करें।',
            'session_expired' => 'सेशन खत्म हो गया। फिर से कोशिश करें।',
            'workspace_not_found' => 'वर्कस्पेस नहीं मिला।',
            'invalid_state' => 'अमान्य स्थिति। फिर से कोशिश करें।',
            'failed_to_authenticate' => 'पहचान की पुष्टि नहीं हो सकी।',
            'failed_to_get_profile' => 'प्रोफ़ाइल नहीं मिल सकी।',
            'page_not_found' => 'पेज नहीं मिला।',
            'channel_not_found' => 'चैनल नहीं मिला।',
            'pages_read_incomplete' => 'हम आपके पेज पूरी तरह पढ़ नहीं सके। थोड़ी देर में फिर से कोशिश करें।',
            'publish_permission_missing' => 'आपकी पोस्ट पब्लिश करने के लिए FirstPost को अनुमति चाहिए। फिर से कनेक्ट करें और वह अनुमति चुनी रहने दें।',
            'cancelled' => 'कनेक्शन रद्द हो गया।',
            'pages_missing_permission' => 'हमें पेज मिले, लेकिन किसी पर भी आप पोस्ट नहीं कर सकते। आपको उस पेज पर कोई भूमिका चाहिए और सभी अनुमतियां स्वीकार होनी चाहिए।',
            'no_facebook_pages' => 'कोई Facebook पेज नहीं मिला। आपको कम से कम एक पेज का एडमिन होना चाहिए।',
            'no_facebook_instagram_pages' => 'Instagram खातों से जुड़ा कोई Facebook पेज नहीं मिला।',
            'no_youtube_channels' => 'कोई YouTube चैनल नहीं मिला। पहले एक चैनल बनाएं।',
            'not_linkedin_admin' => 'आप किसी भी LinkedIn पेज के एडमिन नहीं हैं।',
            'no_google_business_locations' => 'Google Business Profile की कोई लोकेशन नहीं मिली। पहले अपने बिज़नेस को वेरिफ़ाई करें।',
            'location_not_found' => 'लोकेशन नहीं मिली।',
        ],
    ],
];
