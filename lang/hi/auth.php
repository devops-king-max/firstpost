<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'ये लॉगिन जानकारी हमारे रिकॉर्ड से मेल नहीं खाती।',
    'password' => 'दिया गया पासवर्ड गलत है।',
    'throttle' => 'लॉगिन की बहुत ज़्यादा कोशिशें हो गईं। :seconds सेकंड बाद फिर से कोशिश करें।',

    'flash' => [
        'welcome' => 'FirstPost में आपका स्वागत है!',
        'welcome_trial' => 'FirstPost में आपका स्वागत है! आपका ट्रायल शुरू हो गया है।',
    ],

    'or_continue_with' => 'या इसके साथ जारी रखें',
    'or_continue_with_email' => 'या ईमेल के साथ जारी रखें',
    'google_login' => 'Google से लॉग इन करें',
    'google_signup' => 'Google से साइन अप करें',
    'github_login' => 'GitHub से लॉग इन करें',
    'social_no_account' => 'इस :provider ईमेल से अभी कोई खाता नहीं है। अपने वर्कस्पेस एडमिन से आपके लिए खाता बनाने को कहें।',
    'google_email_not_verified' => 'Google ने इस ईमेल पते की पुष्टि नहीं की है, इसलिए हम इससे साइन इन नहीं कर सकते।',
    'github_signup' => 'GitHub से साइन अप करें',
    'github_email_unavailable' => 'GitHub से आपका ईमेल नहीं मिल सका। अपना GitHub ईमेल सार्वजनिक करें या ईमेल की अनुमति दें, फिर से कोशिश करें।',

    'showcase' => [
        'title' => 'हर चैनल की योजना, पोस्टिंग और ग्रोथ, एक ही जगह से',
        'description' => 'अपने सभी सोशल चैनलों के लिए पोस्ट शेड्यूल करें, अपनी टीम के साथ उन पर काम करें और देखें कि क्या नतीजे दे रहा है।',
        'points' => [
            'schedule' => 'मिनटों में एक हफ़्ते की पोस्ट शेड्यूल करें',
            'collaborate' => 'अपनी टीम के साथ पोस्ट की समीक्षा और मंज़ूरी करें',
            'insights' => 'देखें कि कौन-सी पोस्ट नतीजे दे रही हैं',
        ],
    ],

    'login' => [
        'title' => 'FirstPost में लॉग इन करें',
        'page_title' => 'Log in',
        'email' => 'ईमेल पता',
        'password' => 'पासवर्ड',
        'show_password' => 'पासवर्ड दिखाएं',
        'hide_password' => 'पासवर्ड छिपाएं',
        'forgot_password' => 'पासवर्ड भूल गए?',
        'remember_me' => 'मुझे याद रखें',
        'submit' => 'Log in',
        'no_account' => 'खाता नहीं है?',
        'sign_up' => 'साइन अप करें',
    ],

    'register' => [
        'title' => 'FirstPost खाता बनाएं',
        'page_title' => 'रजिस्टर करें',
        'name' => 'नाम',
        'name_placeholder' => 'पूरा नाम',
        'email' => 'ईमेल पता',
        'password' => 'पासवर्ड',
        'show_password' => 'पासवर्ड दिखाएं',
        'hide_password' => 'पासवर्ड छिपाएं',
        'submit' => 'खाता बनाएं',
        'has_account' => 'पहले से खाता है?',
        'log_in' => 'Log in',
        'password_requirements' => [
            'min' => 'कम से कम :count अक्षर',
            'mixed_case' => 'बड़े और छोटे अक्षर',
            'number' => 'कम से कम 1 अंक',
            'symbol' => 'कम से कम 1 चिह्न',
        ],
    ],

    'forgot_password' => [
        'title' => 'पासवर्ड भूल गए',
        'description' => 'पासवर्ड रीसेट लिंक पाने के लिए अपना ईमेल डालें',
        'page_title' => 'पासवर्ड भूल गए',
        'email' => 'ईमेल पता',
        'submit' => 'पासवर्ड रीसेट लिंक ईमेल करें',
        'return_to' => 'या वापस जाएं',
        'log_in' => 'लॉग इन पर',
    ],

    'change_password' => [
        'page_title' => 'पासवर्ड चुनें',
        'title' => 'अपना खुद का पासवर्ड चुनें',
        'description' => 'आपने अपने एडमिन के दिए पासवर्ड से साइन इन किया है। आगे बढ़ने के लिए अपना पासवर्ड चुनें।',
        'email' => 'ईमेल',
        'password' => 'नया पासवर्ड',
        'confirm_password' => 'नए पासवर्ड की पुष्टि करें',
        'submit' => 'पासवर्ड सहेजें',
        'sign_out' => 'साइन आउट',
        'same_as_temporary' => 'जो पासवर्ड आपको दिया गया था, उससे अलग पासवर्ड चुनें।',
        'required' => 'आगे बढ़ने से पहले अपना पासवर्ड चुनें।',
    ],

    'reset_password' => [
        'title' => 'पासवर्ड रीसेट करें',
        'description' => 'नीचे अपना नया पासवर्ड डालें',
        'page_title' => 'पासवर्ड रीसेट करें',
        'email' => 'ईमेल',
        'password' => 'पासवर्ड',
        'confirm_password' => 'पासवर्ड की पुष्टि करें',
        'confirm_placeholder' => 'पासवर्ड की पुष्टि करें',
        'submit' => 'पासवर्ड रीसेट करें',
    ],

    'verify_email' => [
        'title' => 'ईमेल वेरिफ़ाई करें',
        'description' => 'हमने अभी आपको जो लिंक ईमेल किया है, उस पर क्लिक करके अपना ईमेल पता वेरिफ़ाई करें।',
        'page_title' => 'ईमेल वेरिफ़िकेशन',
        'link_sent' => 'रजिस्ट्रेशन के समय दिए गए ईमेल पते पर नया वेरिफ़िकेशन लिंक भेज दिया गया है।',
        'resend' => 'वेरिफ़िकेशन ईमेल फिर से भेजें',
        'log_out' => 'लॉग आउट करें',
    ],

    'accept_invite' => [
        'page_title' => 'आमंत्रण स्वीकार करें',
        'title' => 'आपको आमंत्रित किया गया है!',
        'description' => 'आपको :workspace वर्कस्पेस में शामिल होने के लिए आमंत्रित किया गया है।',
        'workspace' => 'वर्कस्पेस',
        'your_role' => 'आपकी भूमिका',
        'email' => 'ईमेल',
        'accept' => 'आमंत्रण स्वीकार करें',
        'decline' => 'आमंत्रण अस्वीकार करें',
        'login_prompt' => 'यह आमंत्रण स्वीकार करने के लिए लॉग इन करें या खाता बनाएं।',
        'log_in' => 'Log in',
        'create_account' => 'खाता बनाएं',
        'expired_title' => 'यह आमंत्रण अब मान्य नहीं है',
        'expired_description' => 'इस आमंत्रण का वर्कस्पेस हटा दिया गया है। अगर आपको अब भी ऐक्सेस चाहिए, तो खाते के मालिक से नया आमंत्रण मांगें।',
        'expired_action' => 'होम पर जाएं',
    ],

];
