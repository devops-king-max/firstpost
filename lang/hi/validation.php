<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute फ़ील्ड को स्वीकार करना ज़रूरी है।',
    'accepted_if' => 'जब :other :value हो, तब :attribute फ़ील्ड को स्वीकार करना ज़रूरी है।',
    'active_url' => ':attribute फ़ील्ड एक मान्य URL होना चाहिए।',
    'after' => ':attribute फ़ील्ड :date के बाद की तारीख होनी चाहिए।',
    'after_or_equal' => ':attribute फ़ील्ड :date या उसके बाद की तारीख होनी चाहिए।',
    'alpha' => ':attribute फ़ील्ड में सिर्फ़ अक्षर होने चाहिए।',
    'alpha_dash' => ':attribute फ़ील्ड में सिर्फ़ अक्षर, संख्याएं, डैश और अंडरस्कोर होने चाहिए।',
    'alpha_num' => ':attribute फ़ील्ड में सिर्फ़ अक्षर और संख्याएं होनी चाहिए।',
    'any_of' => ':attribute फ़ील्ड अमान्य है।',
    'array' => ':attribute फ़ील्ड एक ऐरे होना चाहिए।',
    'ascii' => ':attribute फ़ील्ड में सिर्फ़ सिंगल-बाइट अक्षर, संख्याएं और चिह्न होने चाहिए।',
    'before' => ':attribute फ़ील्ड :date से पहले की तारीख होनी चाहिए।',
    'before_or_equal' => ':attribute फ़ील्ड :date या उससे पहले की तारीख होनी चाहिए।',
    'between' => [
        'array' => ':attribute फ़ील्ड में :min से :max आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड :min से :max किलोबाइट के बीच होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :min और :max के बीच होना चाहिए।',
        'string' => ':attribute फ़ील्ड :min से :max अक्षरों के बीच होना चाहिए।',
    ],
    'boolean' => ':attribute फ़ील्ड true या false होना चाहिए।',
    'can' => ':attribute फ़ील्ड में एक अनधिकृत मान है।',
    'confirmed' => ':attribute फ़ील्ड की पुष्टि मेल नहीं खाती।',
    'contains' => ':attribute फ़ील्ड में एक ज़रूरी मान नहीं है।',
    'current_password' => 'पासवर्ड गलत है।',
    'date' => ':attribute फ़ील्ड एक मान्य तारीख होनी चाहिए।',
    'date_equals' => ':attribute फ़ील्ड :date के बराबर तारीख होनी चाहिए।',
    'date_format' => ':attribute फ़ील्ड :format फ़ॉर्मेट से मेल खाना चाहिए।',
    'decimal' => ':attribute फ़ील्ड में :decimal दशमलव स्थान होने चाहिए।',
    'declined' => ':attribute फ़ील्ड को अस्वीकार करना ज़रूरी है।',
    'declined_if' => 'जब :other :value हो, तब :attribute फ़ील्ड को अस्वीकार करना ज़रूरी है।',
    'different' => ':attribute फ़ील्ड और :other अलग-अलग होने चाहिए।',
    'digits' => ':attribute फ़ील्ड :digits अंकों का होना चाहिए।',
    'digits_between' => ':attribute फ़ील्ड :min से :max अंकों के बीच होना चाहिए।',
    'dimensions' => ':attribute फ़ील्ड में इमेज का आकार अमान्य है।',
    'distinct' => ':attribute फ़ील्ड में दोहराया गया मान है।',
    'doesnt_contain' => ':attribute फ़ील्ड में इनमें से कुछ भी नहीं होना चाहिए: :values।',
    'doesnt_end_with' => ':attribute फ़ील्ड इनमें से किसी से खत्म नहीं होना चाहिए: :values।',
    'doesnt_start_with' => ':attribute फ़ील्ड इनमें से किसी से शुरू नहीं होना चाहिए: :values।',
    'email' => ':attribute फ़ील्ड एक मान्य ईमेल पता होना चाहिए।',
    'encoding' => ':attribute फ़ील्ड :encoding में एन्कोड होना चाहिए।',
    'ends_with' => ':attribute फ़ील्ड इनमें से किसी एक से खत्म होना चाहिए: :values।',
    'enum' => 'चुना गया :attribute अमान्य है।',
    'exists' => 'चुना गया :attribute अमान्य है।',
    'extensions' => ':attribute फ़ील्ड का एक्सटेंशन इनमें से कोई एक होना चाहिए: :values।',
    'file' => ':attribute फ़ील्ड एक फ़ाइल होनी चाहिए।',
    'filled' => ':attribute फ़ील्ड में कोई मान होना चाहिए।',
    'gt' => [
        'array' => ':attribute फ़ील्ड में :value से ज़्यादा आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड :value किलोबाइट से बड़ा होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :value से बड़ा होना चाहिए।',
        'string' => ':attribute फ़ील्ड :value अक्षरों से ज़्यादा होना चाहिए।',
    ],
    'gte' => [
        'array' => ':attribute फ़ील्ड में :value या उससे ज़्यादा आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड :value किलोबाइट या उससे बड़ा होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :value या उससे बड़ा होना चाहिए।',
        'string' => ':attribute फ़ील्ड :value अक्षरों या उससे ज़्यादा का होना चाहिए।',
    ],
    'hex_color' => ':attribute फ़ील्ड एक मान्य हेक्साडेसिमल रंग होना चाहिए।',
    'image' => ':attribute फ़ील्ड एक इमेज होनी चाहिए।',
    'in' => 'चुना गया :attribute अमान्य है।',
    'in_array' => ':attribute फ़ील्ड :other में मौजूद होना चाहिए।',
    'in_array_keys' => ':attribute फ़ील्ड में इनमें से कम से कम एक key होनी चाहिए: :values।',
    'integer' => ':attribute फ़ील्ड एक पूर्णांक होना चाहिए।',
    'ip' => ':attribute फ़ील्ड एक मान्य IP पता होना चाहिए।',
    'ipv4' => ':attribute फ़ील्ड एक मान्य IPv4 पता होना चाहिए।',
    'ipv6' => ':attribute फ़ील्ड एक मान्य IPv6 पता होना चाहिए।',
    'json' => ':attribute फ़ील्ड एक मान्य JSON स्ट्रिंग होना चाहिए।',
    'list' => ':attribute फ़ील्ड एक सूची होनी चाहिए।',
    'lowercase' => ':attribute फ़ील्ड छोटे अक्षरों में होना चाहिए।',
    'lt' => [
        'array' => ':attribute फ़ील्ड में :value से कम आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड :value किलोबाइट से छोटा होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :value से छोटा होना चाहिए।',
        'string' => ':attribute फ़ील्ड :value अक्षरों से कम होना चाहिए।',
    ],
    'lte' => [
        'array' => ':attribute फ़ील्ड में :value से ज़्यादा आइटम नहीं होने चाहिए।',
        'file' => ':attribute फ़ील्ड :value किलोबाइट या उससे छोटा होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :value या उससे छोटा होना चाहिए।',
        'string' => ':attribute फ़ील्ड :value अक्षरों या उससे कम का होना चाहिए।',
    ],
    'mac_address' => ':attribute फ़ील्ड एक मान्य MAC पता होना चाहिए।',
    'max' => [
        'array' => ':attribute फ़ील्ड में :max से ज़्यादा आइटम नहीं होने चाहिए।',
        'file' => ':attribute फ़ील्ड :max किलोबाइट से बड़ा नहीं होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :max से बड़ा नहीं होना चाहिए।',
        'string' => ':attribute फ़ील्ड :max अक्षरों से ज़्यादा नहीं होना चाहिए।',
    ],
    'max_digits' => ':attribute फ़ील्ड में :max से ज़्यादा अंक नहीं होने चाहिए।',
    'mimes' => ':attribute फ़ील्ड इस प्रकार की फ़ाइल होनी चाहिए: :values।',
    'mimetypes' => ':attribute फ़ील्ड इस प्रकार की फ़ाइल होनी चाहिए: :values।',
    'min' => [
        'array' => ':attribute फ़ील्ड में कम से कम :min आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड कम से कम :min किलोबाइट का होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड कम से कम :min होना चाहिए।',
        'string' => ':attribute फ़ील्ड कम से कम :min अक्षरों का होना चाहिए।',
    ],
    'min_digits' => ':attribute फ़ील्ड में कम से कम :min अंक होने चाहिए।',
    'missing' => ':attribute फ़ील्ड मौजूद नहीं होना चाहिए।',
    'missing_if' => 'जब :other :value हो, तब :attribute फ़ील्ड मौजूद नहीं होना चाहिए।',
    'missing_unless' => ':attribute फ़ील्ड मौजूद नहीं होना चाहिए, जब तक :other :value न हो।',
    'missing_with' => 'जब :values मौजूद हो, तब :attribute फ़ील्ड मौजूद नहीं होना चाहिए।',
    'missing_with_all' => 'जब :values मौजूद हों, तब :attribute फ़ील्ड मौजूद नहीं होना चाहिए।',
    'multiple_of' => ':attribute फ़ील्ड :value का गुणज होना चाहिए।',
    'not_in' => 'चुना गया :attribute अमान्य है।',
    'not_regex' => ':attribute फ़ील्ड का फ़ॉर्मेट अमान्य है।',
    'numeric' => ':attribute फ़ील्ड एक संख्या होनी चाहिए।',
    'password' => [
        'letters' => ':attribute फ़ील्ड में कम से कम एक अक्षर होना चाहिए।',
        'mixed' => ':attribute फ़ील्ड में कम से कम एक बड़ा और एक छोटा अक्षर होना चाहिए।',
        'numbers' => ':attribute फ़ील्ड में कम से कम एक संख्या होनी चाहिए।',
        'symbols' => ':attribute फ़ील्ड में कम से कम एक चिह्न होना चाहिए।',
        'uncompromised' => 'दिया गया :attribute किसी डेटा लीक में आ चुका है। कृपया कोई दूसरा :attribute चुनें।',
    ],
    'present' => ':attribute फ़ील्ड मौजूद होना चाहिए।',
    'present_if' => 'जब :other :value हो, तब :attribute फ़ील्ड मौजूद होना चाहिए।',
    'present_unless' => ':attribute फ़ील्ड मौजूद होना चाहिए, जब तक :other :value न हो।',
    'present_with' => 'जब :values मौजूद हो, तब :attribute फ़ील्ड मौजूद होना चाहिए।',
    'present_with_all' => 'जब :values मौजूद हों, तब :attribute फ़ील्ड मौजूद होना चाहिए।',
    'prohibited' => ':attribute फ़ील्ड की अनुमति नहीं है।',
    'prohibited_if' => 'जब :other :value हो, तब :attribute फ़ील्ड की अनुमति नहीं है।',
    'prohibited_if_accepted' => 'जब :other स्वीकार किया गया हो, तब :attribute फ़ील्ड की अनुमति नहीं है।',
    'prohibited_if_declined' => 'जब :other अस्वीकार किया गया हो, तब :attribute फ़ील्ड की अनुमति नहीं है।',
    'prohibited_unless' => ':attribute फ़ील्ड की अनुमति नहीं है, जब तक :other :values में न हो।',
    'prohibits' => ':attribute फ़ील्ड के रहते :other मौजूद नहीं हो सकता।',
    'regex' => ':attribute फ़ील्ड का फ़ॉर्मेट अमान्य है।',
    'required' => ':attribute फ़ील्ड ज़रूरी है।',
    'required_array_keys' => ':attribute फ़ील्ड में इनकी एंट्री होनी चाहिए: :values।',
    'required_if' => 'जब :other :value हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_if_accepted' => 'जब :other स्वीकार किया गया हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_if_declined' => 'जब :other अस्वीकार किया गया हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_unless' => ':attribute फ़ील्ड ज़रूरी है, जब तक :other :values में न हो।',
    'required_with' => 'जब :values मौजूद हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_with_all' => 'जब :values मौजूद हों, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_without' => 'जब :values मौजूद न हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'required_without_all' => 'जब :values में से कोई भी मौजूद न हो, तब :attribute फ़ील्ड ज़रूरी है।',
    'same' => ':attribute फ़ील्ड :other से मेल खाना चाहिए।',
    'size' => [
        'array' => ':attribute फ़ील्ड में :size आइटम होने चाहिए।',
        'file' => ':attribute फ़ील्ड :size किलोबाइट का होना चाहिए।',
        'numeric' => ':attribute फ़ील्ड :size होना चाहिए।',
        'string' => ':attribute फ़ील्ड :size अक्षरों का होना चाहिए।',
    ],
    'starts_with' => ':attribute फ़ील्ड इनमें से किसी एक से शुरू होना चाहिए: :values।',
    'string' => ':attribute फ़ील्ड एक स्ट्रिंग होना चाहिए।',
    'timezone' => ':attribute फ़ील्ड एक मान्य टाइम ज़ोन होना चाहिए।',
    'unique' => ':attribute पहले से इस्तेमाल में है।',
    'uploaded' => ':attribute अपलोड नहीं हो सका।',
    'uppercase' => ':attribute फ़ील्ड बड़े अक्षरों में होना चाहिए।',
    'url' => ':attribute फ़ील्ड एक मान्य URL होना चाहिए।',
    'ulid' => ':attribute फ़ील्ड एक मान्य ULID होना चाहिए।',
    'uuid' => ':attribute फ़ील्ड एक मान्य UUID होना चाहिए।',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
