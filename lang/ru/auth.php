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

    'failed' => 'Эти учётные данные не совпадают с нашими записями.',
    'password' => 'Указанный пароль неверен.',
    'throttle' => 'Слишком много попыток входа. Повторите попытку через :seconds сек.',

    'flash' => [
        'welcome' => 'Добро пожаловать в FirstPost!',
        'welcome_trial' => 'Добро пожаловать в FirstPost! Ваш пробный период начался.',
    ],

    'or_continue_with' => 'Или продолжите через',
    'or_continue_with_email' => 'Или продолжите через email',
    'google_login' => 'Войти через Google',
    'google_signup' => 'Зарегистрироваться через Google',
    'github_login' => 'Войти через GitHub',
    'social_no_account' => 'Аккаунта с этим адресом :provider пока нет. Попросите администратора workspace создать его для вас.',
    'google_email_not_verified' => 'Google не подтвердил этот адрес почты, поэтому войти с ним нельзя.',
    'github_signup' => 'Зарегистрироваться через GitHub',
    'github_email_unavailable' => 'Не удалось получить ваш email из GitHub. Сделайте email в GitHub публичным или предоставьте доступ к email, затем попробуйте снова.',

    'showcase' => [
        'title' => 'Планируйте, публикуйте и развивайте все каналы в одном месте',
        'description' => 'Планируйте посты для всех ваших соцсетей, работайте над ними вместе с командой и смотрите, что приносит результат.',
        'points' => [
            'schedule' => 'Запланируйте неделю постов за пару минут',
            'collaborate' => 'Проверяйте и согласовывайте посты с командой',
            'insights' => 'Смотрите, какие посты работают',
        ],
    ],

    'login' => [
        'title' => 'Вход в FirstPost',
        'page_title' => 'Вход',
        'email' => 'Адрес email',
        'password' => 'Пароль',
        'show_password' => 'Показать пароль',
        'hide_password' => 'Скрыть пароль',
        'forgot_password' => 'Забыли пароль?',
        'remember_me' => 'Запомнить меня',
        'submit' => 'Войти',
        'no_account' => 'Нет аккаунта?',
        'sign_up' => 'Зарегистрироваться',
    ],

    'register' => [
        'title' => 'Создайте аккаунт FirstPost',
        'page_title' => 'Регистрация',
        'name' => 'Имя',
        'name_placeholder' => 'Полное имя',
        'email' => 'Адрес email',
        'password' => 'Пароль',
        'show_password' => 'Показать пароль',
        'hide_password' => 'Скрыть пароль',
        'submit' => 'Создать аккаунт',
        'has_account' => 'Уже есть аккаунт?',
        'log_in' => 'Войти',
        'password_requirements' => [
            'min' => 'Не менее :count символов',
            'mixed_case' => 'Заглавные и строчные буквы',
            'number' => 'Хотя бы 1 цифра',
            'symbol' => 'Хотя бы 1 спецсимвол',
        ],
    ],

    'forgot_password' => [
        'title' => 'Восстановление пароля',
        'description' => 'Введите email, чтобы получить ссылку для сброса пароля',
        'page_title' => 'Восстановление пароля',
        'email' => 'Адрес email',
        'submit' => 'Отправить ссылку для сброса',
        'return_to' => 'Или вернитесь ко',
        'log_in' => 'входу',
    ],

    'change_password' => [
        'page_title' => 'Выберите пароль',
        'title' => 'Выберите свой пароль',
        'description' => 'Вы вошли с паролем от вашего админа. Чтобы продолжить, выберите свой.',
        'email' => 'Адрес email',
        'password' => 'Новый пароль',
        'confirm_password' => 'Подтвердите новый пароль',
        'submit' => 'Сохранить пароль',
        'sign_out' => 'Выйти',
        'same_as_temporary' => 'Выберите пароль, отличный от выданного вам.',
        'required' => 'Выберите свой пароль, прежде чем продолжить.',
    ],

    'reset_password' => [
        'title' => 'Сброс пароля',
        'description' => 'Введите новый пароль ниже',
        'page_title' => 'Сброс пароля',
        'email' => 'Email',
        'password' => 'Пароль',
        'confirm_password' => 'Подтвердите пароль',
        'confirm_placeholder' => 'Подтвердите пароль',
        'submit' => 'Сбросить пароль',
    ],

    'verify_email' => [
        'title' => 'Подтверждение email',
        'description' => 'Пожалуйста, подтвердите свой email, перейдя по ссылке, которую мы только что вам отправили.',
        'page_title' => 'Подтверждение email',
        'link_sent' => 'Новая ссылка для подтверждения отправлена на email, указанный при регистрации.',
        'resend' => 'Отправить письмо повторно',
        'log_out' => 'Выйти',
    ],

    'accept_invite' => [
        'page_title' => 'Принять приглашение',
        'title' => 'Вас пригласили!',
        'description' => 'Вас пригласили присоединиться к рабочему пространству :workspace.',
        'workspace' => 'Рабочее пространство',
        'your_role' => 'Ваша роль',
        'email' => 'Email',
        'accept' => 'Принять приглашение',
        'decline' => 'Отклонить приглашение',
        'login_prompt' => 'Войдите или создайте аккаунт, чтобы принять приглашение.',
        'log_in' => 'Войти',
        'create_account' => 'Создать аккаунт',
        'expired_title' => 'Это приглашение больше недействительно',
        'expired_description' => 'Рабочее пространство для этого приглашения было удалено. Попросите владельца аккаунта прислать новое приглашение, если доступ всё ещё нужен.',
        'expired_action' => 'На главную',
    ],

];
