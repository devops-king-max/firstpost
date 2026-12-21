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

    'failed' => 'Te dane logowania nie pasują do naszych rekordów.',
    'password' => 'Podane hasło jest nieprawidłowe.',
    'throttle' => 'Zbyt wiele prób logowania. Spróbuj ponownie za :seconds s.',

    'flash' => [
        'welcome' => 'Witamy w FirstPost!',
        'welcome_trial' => 'Witamy w FirstPost! Twój okres próbny właśnie się rozpoczął.',
    ],

    'or_continue_with' => 'Lub kontynuuj przez',
    'or_continue_with_email' => 'Lub kontynuuj przez e-mail',
    'google_login' => 'Zaloguj się przez Google',
    'google_signup' => 'Zarejestruj się przez Google',
    'github_login' => 'Zaloguj się przez GitHub',
    'social_no_account' => 'Żadne konto nie używa jeszcze tego adresu e-mail z :provider. Poproś administratora workspace\'u o założenie konta.',
    'google_email_not_verified' => 'Google nie zweryfikował tego adresu e-mail, więc nie możemy się nim zalogować.',
    'github_signup' => 'Zarejestruj się przez GitHub',
    'github_email_unavailable' => 'Nie udało się pobrać Twojego adresu e-mail z GitHuba. Ustaw swój adres e-mail w GitHubie jako publiczny lub przyznaj uprawnienie do e-maila, a następnie spróbuj ponownie.',

    'showcase' => [
        'title' => 'Planuj, publikuj i rozwijaj wszystkie kanały w jednym miejscu',
        'description' => 'Planuj posty na wszystkie swoje kanały społecznościowe, pracuj nad nimi z zespołem i sprawdzaj, co daje wyniki.',
        'points' => [
            'schedule' => 'Zaplanuj posty na cały tydzień w kilka minut',
            'collaborate' => 'Sprawdzaj i zatwierdzaj posty z zespołem',
            'insights' => 'Zobacz, które posty dają wyniki',
        ],
    ],

    'login' => [
        'title' => 'Zaloguj się do FirstPost',
        'page_title' => 'Zaloguj się',
        'email' => 'Adres e-mail',
        'password' => 'Hasło',
        'show_password' => 'Pokaż hasło',
        'hide_password' => 'Ukryj hasło',
        'forgot_password' => 'Nie pamiętasz hasła?',
        'remember_me' => 'Zapamiętaj mnie',
        'submit' => 'Zaloguj się',
        'no_account' => 'Nie masz konta?',
        'sign_up' => 'Zarejestruj się',
    ],

    'register' => [
        'title' => 'Utwórz konto FirstPost',
        'page_title' => 'Rejestracja',
        'name' => 'Imię i nazwisko',
        'name_placeholder' => 'Imię i nazwisko',
        'email' => 'Adres e-mail',
        'password' => 'Hasło',
        'show_password' => 'Pokaż hasło',
        'hide_password' => 'Ukryj hasło',
        'submit' => 'Utwórz konto',
        'has_account' => 'Masz już konto?',
        'log_in' => 'Zaloguj się',
        'password_requirements' => [
            'min' => 'Co najmniej :count znaków',
            'mixed_case' => 'Wielkie i małe litery',
            'number' => 'Co najmniej 1 cyfra',
            'symbol' => 'Co najmniej 1 symbol',
        ],
    ],

    'forgot_password' => [
        'title' => 'Nie pamiętasz hasła',
        'description' => 'Wprowadź swój e-mail, aby otrzymać link do zresetowania hasła',
        'page_title' => 'Nie pamiętasz hasła',
        'email' => 'Adres e-mail',
        'submit' => 'Wyślij link do resetu hasła',
        'return_to' => 'Lub wróć do',
        'log_in' => 'logowania',
    ],

    'change_password' => [
        'page_title' => 'Wybierz hasło',
        'title' => 'Wybierz własne hasło',
        'description' => 'Zalogowano hasłem od Twojego admina. Aby kontynuować, wybierz własne.',
        'email' => 'Adres e-mail',
        'password' => 'Nowe hasło',
        'confirm_password' => 'Potwierdź nowe hasło',
        'submit' => 'Zapisz hasło',
        'sign_out' => 'Wyloguj się',
        'same_as_temporary' => 'Wybierz hasło inne niż to, które dostałeś(-aś).',
        'required' => 'Wybierz własne hasło, zanim przejdziesz dalej.',
    ],

    'reset_password' => [
        'title' => 'Zresetuj hasło',
        'description' => 'Wprowadź poniżej swoje nowe hasło',
        'page_title' => 'Zresetuj hasło',
        'email' => 'E-mail',
        'password' => 'Hasło',
        'confirm_password' => 'Potwierdź hasło',
        'confirm_placeholder' => 'Potwierdź hasło',
        'submit' => 'Zresetuj hasło',
    ],

    'verify_email' => [
        'title' => 'Zweryfikuj e-mail',
        'description' => 'Zweryfikuj swój adres e-mail, klikając w link, który właśnie do Ciebie wysłaliśmy.',
        'page_title' => 'Weryfikacja e-maila',
        'link_sent' => 'Nowy link weryfikacyjny został wysłany na adres e-mail podany podczas rejestracji.',
        'resend' => 'Wyślij ponownie e-mail weryfikacyjny',
        'log_out' => 'Wyloguj się',
    ],

    'accept_invite' => [
        'page_title' => 'Zaakceptuj zaproszenie',
        'title' => 'Otrzymałeś zaproszenie!',
        'description' => 'Otrzymałeś zaproszenie do przestrzeni roboczej :workspace.',
        'workspace' => 'Przestrzeń robocza',
        'your_role' => 'Twoja rola',
        'email' => 'E-mail',
        'accept' => 'Zaakceptuj zaproszenie',
        'decline' => 'Odrzuć zaproszenie',
        'login_prompt' => 'Zaloguj się lub załóż konto, aby zaakceptować to zaproszenie.',
        'log_in' => 'Zaloguj się',
        'create_account' => 'Utwórz konto',
        'expired_title' => 'To zaproszenie jest już nieważne',
        'expired_description' => 'Przestrzeń robocza z tego zaproszenia została usunięta. Poproś właściciela konta o nowe zaproszenie, jeśli nadal potrzebujesz dostępu.',
        'expired_action' => 'Przejdź do strony głównej',
    ],

];
