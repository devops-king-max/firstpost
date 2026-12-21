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

    'failed' => 'Deze gegevens komen niet overeen met onze administratie.',
    'password' => 'Het opgegeven wachtwoord is onjuist.',
    'throttle' => 'Te veel inlogpogingen. Probeer het over :seconds seconden opnieuw.',

    'flash' => [
        'welcome' => 'Welkom bij FirstPost!',
        'welcome_trial' => 'Welkom bij FirstPost! Je proefperiode is gestart.',
    ],

    'or_continue_with' => 'Of ga verder met',
    'or_continue_with_email' => 'Of ga verder met e-mail',
    'google_login' => 'Inloggen met Google',
    'google_signup' => 'Aanmelden met Google',
    'github_login' => 'Inloggen met GitHub',
    'social_no_account' => 'Er is nog geen account met dit :provider-e-mailadres. Vraag de beheerder van je workspace er een voor je aan te maken.',
    'google_email_not_verified' => 'Google heeft dit e-mailadres niet geverifieerd, dus we kunnen je er niet mee inloggen.',
    'github_signup' => 'Aanmelden met GitHub',
    'github_email_unavailable' => 'Kan je e-mailadres niet ophalen van GitHub. Maak je GitHub-e-mailadres openbaar of verleen de e-mailscope en probeer het opnieuw.',

    'showcase' => [
        'title' => 'Plan, publiceer en groei met al je kanalen vanaf één plek',
        'description' => 'Plan berichten voor al je socialemediakanalen, werk er samen met je team aan en zie wat resultaat oplevert.',
        'points' => [
            'schedule' => 'Plan een week aan berichten in een paar minuten',
            'collaborate' => 'Controleer en keur berichten goed met je team',
            'insights' => 'Zie welke berichten resultaat opleveren',
        ],
    ],

    'login' => [
        'title' => 'Inloggen bij FirstPost',
        'page_title' => 'Inloggen',
        'email' => 'E-mailadres',
        'password' => 'Wachtwoord',
        'show_password' => 'Wachtwoord tonen',
        'hide_password' => 'Wachtwoord verbergen',
        'forgot_password' => 'Wachtwoord vergeten?',
        'remember_me' => 'Ingelogd blijven',
        'submit' => 'Inloggen',
        'no_account' => 'Nog geen account?',
        'sign_up' => 'Aanmelden',
    ],

    'register' => [
        'title' => 'Maak een FirstPost-account',
        'page_title' => 'Registreren',
        'name' => 'Naam',
        'name_placeholder' => 'Volledige naam',
        'email' => 'E-mailadres',
        'password' => 'Wachtwoord',
        'show_password' => 'Wachtwoord tonen',
        'hide_password' => 'Wachtwoord verbergen',
        'submit' => 'Account aanmaken',
        'has_account' => 'Heb je al een account?',
        'log_in' => 'Inloggen',
        'password_requirements' => [
            'min' => 'Minstens :count tekens',
            'mixed_case' => 'Hoofdletters en kleine letters',
            'number' => 'Minstens 1 cijfer',
            'symbol' => 'Minstens 1 symbool',
        ],
    ],

    'forgot_password' => [
        'title' => 'Wachtwoord vergeten',
        'description' => 'Voer je e-mailadres in om een link te ontvangen om je wachtwoord opnieuw in te stellen',
        'page_title' => 'Wachtwoord vergeten',
        'email' => 'E-mailadres',
        'submit' => 'Stuur reset-link per e-mail',
        'return_to' => 'Of ga terug naar',
        'log_in' => 'inloggen',
    ],

    'change_password' => [
        'page_title' => 'Kies je wachtwoord',
        'title' => 'Kies je eigen wachtwoord',
        'description' => 'Je bent ingelogd met een wachtwoord van je admin. Kies een eigen wachtwoord om verder te gaan.',
        'email' => 'E-mailadres',
        'password' => 'Nieuw wachtwoord',
        'confirm_password' => 'Nieuw wachtwoord bevestigen',
        'submit' => 'Wachtwoord opslaan',
        'sign_out' => 'Uitloggen',
        'same_as_temporary' => 'Kies een ander wachtwoord dan het wachtwoord dat je hebt gekregen.',
        'required' => 'Kies je eigen wachtwoord voordat je verdergaat.',
    ],

    'reset_password' => [
        'title' => 'Wachtwoord opnieuw instellen',
        'description' => 'Voer hieronder je nieuwe wachtwoord in',
        'page_title' => 'Wachtwoord opnieuw instellen',
        'email' => 'E-mail',
        'password' => 'Wachtwoord',
        'confirm_password' => 'Bevestig wachtwoord',
        'confirm_placeholder' => 'Bevestig wachtwoord',
        'submit' => 'Wachtwoord opnieuw instellen',
    ],

    'verify_email' => [
        'title' => 'E-mail verifiëren',
        'description' => 'Verifieer je e-mailadres door op de link te klikken die we je zojuist per e-mail hebben gestuurd.',
        'page_title' => 'E-mailverificatie',
        'link_sent' => 'Er is een nieuwe verificatielink verstuurd naar het e-mailadres dat je bij registratie hebt opgegeven.',
        'resend' => 'Verificatiemail opnieuw versturen',
        'log_out' => 'Uitloggen',
    ],

    'accept_invite' => [
        'page_title' => 'Uitnodiging accepteren',
        'title' => 'Je bent uitgenodigd!',
        'description' => 'Je bent uitgenodigd om deel te nemen aan de workspace :workspace.',
        'workspace' => 'Workspace',
        'your_role' => 'Jouw rol',
        'email' => 'E-mail',
        'accept' => 'Uitnodiging accepteren',
        'decline' => 'Uitnodiging weigeren',
        'login_prompt' => 'Log in of maak een account aan om deze uitnodiging te accepteren.',
        'log_in' => 'Inloggen',
        'create_account' => 'Account aanmaken',
        'expired_title' => 'Deze uitnodiging is niet meer geldig',
        'expired_description' => 'De workspace van deze uitnodiging is verwijderd. Vraag de accounteigenaar om een nieuwe uitnodiging als je nog toegang nodig hebt.',
        'expired_action' => 'Naar home',
    ],

];
