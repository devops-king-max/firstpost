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

    'failed' => 'بيانات الاعتماد هذه لا تطابق سجلاتنا.',
    'password' => 'كلمة المرور المُدخلة غير صحيحة.',
    'throttle' => 'عدد كبير جدًا من محاولات تسجيل الدخول. يرجى المحاولة مرة أخرى بعد :seconds ثانية.',

    'flash' => [
        'welcome' => 'مرحبًا بك في FirstPost!',
        'welcome_trial' => 'مرحبًا بك في FirstPost! لقد بدأت فترتك التجريبية.',
    ],

    'or_continue_with' => 'أو تابع باستخدام',
    'or_continue_with_email' => 'أو تابع باستخدام البريد الإلكتروني',
    'google_login' => 'تسجيل الدخول عبر Google',
    'google_signup' => 'التسجيل عبر Google',
    'github_login' => 'تسجيل الدخول عبر GitHub',
    'social_no_account' => 'لا يوجد حساب يستخدم بريد :provider هذا بعد. اطلب من مشرف مساحة العمل إنشاء حساب لك.',
    'google_email_not_verified' => 'لم تتحقق Google من عنوان البريد هذا، لذا لا يمكننا تسجيل دخولك به.',
    'github_signup' => 'التسجيل عبر GitHub',
    'github_email_unavailable' => 'تعذر جلب بريدك الإلكتروني من GitHub. اجعل بريدك على GitHub عامًا أو امنح نطاق الوصول إلى البريد، ثم حاول مرة أخرى.',

    'showcase' => [
        'title' => 'خطّط وانشر ونمِّ كل قنواتك من مكان واحد',
        'description' => 'جدول منشوراتك لكل قنواتك الاجتماعية، واعمل عليها مع فريقك، وتعرّف على ما يحقق النتائج.',
        'points' => [
            'schedule' => 'جدول منشورات أسبوع كامل في دقائق',
            'collaborate' => 'راجع المنشورات واعتمدها مع فريقك',
            'insights' => 'اعرف أي المنشورات تحقق نتائج',
        ],
    ],

    'login' => [
        'title' => 'تسجيل الدخول إلى FirstPost',
        'page_title' => 'تسجيل الدخول',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'show_password' => 'إظهار كلمة المرور',
        'hide_password' => 'إخفاء كلمة المرور',
        'forgot_password' => 'نسيت كلمة المرور؟',
        'remember_me' => 'تذكّرني',
        'submit' => 'تسجيل الدخول',
        'no_account' => 'ليس لديك حساب؟',
        'sign_up' => 'إنشاء حساب',
    ],

    'register' => [
        'title' => 'أنشئ حساب FirstPost',
        'page_title' => 'التسجيل',
        'name' => 'الاسم',
        'name_placeholder' => 'الاسم الكامل',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'show_password' => 'إظهار كلمة المرور',
        'hide_password' => 'إخفاء كلمة المرور',
        'submit' => 'إنشاء حساب',
        'has_account' => 'هل لديك حساب بالفعل؟',
        'log_in' => 'تسجيل الدخول',
        'password_requirements' => [
            'min' => ':count أحرف على الأقل',
            'mixed_case' => 'أحرف كبيرة وصغيرة',
            'number' => 'رقم واحد على الأقل',
            'symbol' => 'رمز واحد على الأقل',
        ],
    ],

    'forgot_password' => [
        'title' => 'نسيت كلمة المرور',
        'description' => 'أدخل بريدك الإلكتروني لاستلام رابط إعادة تعيين كلمة المرور',
        'page_title' => 'نسيت كلمة المرور',
        'email' => 'البريد الإلكتروني',
        'submit' => 'إرسال رابط إعادة تعيين كلمة المرور',
        'return_to' => 'أو، العودة إلى',
        'log_in' => 'تسجيل الدخول',
    ],

    'change_password' => [
        'page_title' => 'اختر كلمة مرورك',
        'title' => 'اختر كلمة مرور خاصة بك',
        'description' => 'سجّلت الدخول بكلمة مرور من المسؤول. اختر كلمة مرور خاصة بك للمتابعة.',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور الجديدة',
        'confirm_password' => 'تأكيد كلمة المرور الجديدة',
        'submit' => 'حفظ كلمة المرور',
        'sign_out' => 'تسجيل الخروج',
        'same_as_temporary' => 'اختر كلمة مرور مختلفة عن التي أُعطيت لك.',
        'required' => 'اختر كلمة مرور خاصة بك قبل المتابعة.',
    ],

    'reset_password' => [
        'title' => 'إعادة تعيين كلمة المرور',
        'description' => 'يرجى إدخال كلمة المرور الجديدة أدناه',
        'page_title' => 'إعادة تعيين كلمة المرور',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'confirm_password' => 'تأكيد كلمة المرور',
        'confirm_placeholder' => 'تأكيد كلمة المرور',
        'submit' => 'إعادة تعيين كلمة المرور',
    ],

    'verify_email' => [
        'title' => 'تأكيد البريد الإلكتروني',
        'description' => 'يرجى تأكيد بريدك الإلكتروني بالنقر على الرابط الذي أرسلناه إليك للتو.',
        'page_title' => 'تأكيد البريد الإلكتروني',
        'link_sent' => 'تم إرسال رابط تأكيد جديد إلى البريد الإلكتروني الذي قدّمته أثناء التسجيل.',
        'resend' => 'إعادة إرسال بريد التأكيد',
        'log_out' => 'تسجيل الخروج',
    ],

    'accept_invite' => [
        'page_title' => 'قبول الدعوة',
        'title' => 'لقد تمت دعوتك!',
        'description' => 'لقد تمت دعوتك للانضمام إلى مساحة العمل :workspace.',
        'workspace' => 'مساحة العمل',
        'your_role' => 'دورك',
        'email' => 'البريد الإلكتروني',
        'accept' => 'قبول الدعوة',
        'decline' => 'رفض الدعوة',
        'login_prompt' => 'سجّل الدخول أو أنشئ حسابًا لقبول هذه الدعوة.',
        'log_in' => 'تسجيل الدخول',
        'create_account' => 'إنشاء حساب',
        'expired_title' => 'هذه الدعوة لم تعد صالحة',
        'expired_description' => 'تم حذف مساحة العمل المرتبطة بهذه الدعوة. اطلب دعوة جديدة من مالك الحساب إذا كنت لا تزال بحاجة إلى الوصول.',
        'expired_action' => 'الانتقال إلى الصفحة الرئيسية',
    ],

];
