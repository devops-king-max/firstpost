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

    'failed' => 'Αυτά τα στοιχεία δεν ταιριάζουν με τα αρχεία μας.',
    'password' => 'Ο κωδικός πρόσβασης που δώσατε είναι εσφαλμένος.',
    'throttle' => 'Πάρα πολλές προσπάθειες σύνδεσης. Παρακαλούμε δοκιμάστε ξανά σε :seconds δευτερόλεπτα.',

    'flash' => [
        'welcome' => 'Καλώς ήρθατε στο FirstPost!',
        'welcome_trial' => 'Καλώς ήρθατε στο FirstPost! Η δοκιμαστική σας περίοδος ξεκίνησε.',
    ],

    'or_continue_with' => 'Ή συνεχίστε με',
    'or_continue_with_email' => 'Ή συνεχίστε με email',
    'google_login' => 'Σύνδεση με Google',
    'google_signup' => 'Εγγραφή με Google',
    'github_login' => 'Σύνδεση με GitHub',
    'social_no_account' => 'Δεν υπάρχει ακόμη λογαριασμός με αυτό το email :provider. Ζητήστε από τον διαχειριστή του workspace να δημιουργήσει έναν για εσάς.',
    'google_email_not_verified' => 'Η Google δεν έχει επαληθεύσει αυτό το email, οπότε δεν μπορούμε να συνδέσουμε με αυτό.',
    'github_signup' => 'Εγγραφή με GitHub',
    'github_email_unavailable' => 'Δεν ήταν δυνατή η ανάκτηση του email σας από το GitHub. Κάντε δημόσιο το email σας στο GitHub ή παραχωρήστε το scope email και δοκιμάστε ξανά.',

    'showcase' => [
        'title' => 'Σχεδιάστε, δημοσιεύστε και αναπτύξτε κάθε κανάλι από ένα σημείο',
        'description' => 'Προγραμματίστε αναρτήσεις για όλα τα κανάλια σας, δουλέψτε τις με την ομάδα σας και δείτε τι φέρνει αποτελέσματα.',
        'points' => [
            'schedule' => 'Προγραμματίστε μια εβδομάδα αναρτήσεων σε λίγα λεπτά',
            'collaborate' => 'Ελέγξτε και εγκρίνετε αναρτήσεις με την ομάδα σας',
            'insights' => 'Δείτε ποιες αναρτήσεις αποδίδουν',
        ],
    ],

    'login' => [
        'title' => 'Σύνδεση στο FirstPost',
        'page_title' => 'Σύνδεση',
        'email' => 'Διεύθυνση email',
        'password' => 'Κωδικός πρόσβασης',
        'show_password' => 'Εμφάνιση κωδικού',
        'hide_password' => 'Απόκρυψη κωδικού',
        'forgot_password' => 'Ξεχάσατε τον κωδικό;',
        'remember_me' => 'Να με θυμάσαι',
        'submit' => 'Σύνδεση',
        'no_account' => 'Δεν έχετε λογαριασμό;',
        'sign_up' => 'Εγγραφή',
    ],

    'register' => [
        'title' => 'Νέος λογαριασμός FirstPost',
        'page_title' => 'Εγγραφή',
        'name' => 'Όνομα',
        'name_placeholder' => 'Ονοματεπώνυμο',
        'email' => 'Διεύθυνση email',
        'password' => 'Κωδικός πρόσβασης',
        'show_password' => 'Εμφάνιση κωδικού',
        'hide_password' => 'Απόκρυψη κωδικού',
        'submit' => 'Δημιουργία λογαριασμού',
        'has_account' => 'Έχετε ήδη λογαριασμό;',
        'log_in' => 'Σύνδεση',
        'password_requirements' => [
            'min' => 'Τουλάχιστον :count χαρακτήρες',
            'mixed_case' => 'Κεφαλαία και πεζά γράμματα',
            'number' => 'Τουλάχιστον 1 αριθμός',
            'symbol' => 'Τουλάχιστον 1 σύμβολο',
        ],
    ],

    'forgot_password' => [
        'title' => 'Ξεχάσατε τον κωδικό',
        'description' => 'Εισάγετε το email σας για να λάβετε έναν σύνδεσμο επαναφοράς κωδικού',
        'page_title' => 'Ξεχάσατε τον κωδικό',
        'email' => 'Διεύθυνση email',
        'submit' => 'Αποστολή συνδέσμου επαναφοράς μέσω email',
        'return_to' => 'Ή, επιστρέψτε στη',
        'log_in' => 'σύνδεση',
    ],

    'change_password' => [
        'page_title' => 'Επιλέξτε κωδικό',
        'title' => 'Επιλέξτε τον δικό σας κωδικό',
        'description' => 'Συνδεθήκατε με κωδικό από τον διαχειριστή σας. Επιλέξτε τον δικό σας για να συνεχίσετε.',
        'email' => 'Email',
        'password' => 'Νέος κωδικός πρόσβασης',
        'confirm_password' => 'Επιβεβαίωση νέου κωδικού',
        'submit' => 'Αποθήκευση κωδικού',
        'sign_out' => 'Αποσύνδεση',
        'same_as_temporary' => 'Επιλέξτε κωδικό διαφορετικό από αυτόν που σας δόθηκε.',
        'required' => 'Επιλέξτε τον δικό σας κωδικό πριν συνεχίσετε.',
    ],

    'reset_password' => [
        'title' => 'Επαναφορά κωδικού',
        'description' => 'Παρακαλούμε εισάγετε τον νέο κωδικό πρόσβασής σας παρακάτω',
        'page_title' => 'Επαναφορά κωδικού',
        'email' => 'Email',
        'password' => 'Κωδικός πρόσβασης',
        'confirm_password' => 'Επιβεβαίωση κωδικού',
        'confirm_placeholder' => 'Επιβεβαίωση κωδικού',
        'submit' => 'Επαναφορά κωδικού',
    ],

    'verify_email' => [
        'title' => 'Επαλήθευση email',
        'description' => 'Παρακαλούμε επαληθεύστε τη διεύθυνση email σας κάνοντας κλικ στον σύνδεσμο που μόλις σας στείλαμε.',
        'page_title' => 'Επαλήθευση email',
        'link_sent' => 'Ένας νέος σύνδεσμος επαλήθευσης στάλθηκε στη διεύθυνση email που δώσατε κατά την εγγραφή.',
        'resend' => 'Επαναποστολή email επαλήθευσης',
        'log_out' => 'Αποσύνδεση',
    ],

    'accept_invite' => [
        'page_title' => 'Αποδοχή πρόσκλησης',
        'title' => 'Λάβατε πρόσκληση!',
        'description' => 'Λάβατε πρόσκληση να συμμετάσχετε στο workspace :workspace.',
        'workspace' => 'Workspace',
        'your_role' => 'Ο ρόλος σας',
        'email' => 'Email',
        'accept' => 'Αποδοχή πρόσκλησης',
        'decline' => 'Απόρριψη πρόσκλησης',
        'login_prompt' => 'Συνδεθείτε ή δημιουργήστε λογαριασμό για να αποδεχτείτε αυτή την πρόσκληση.',
        'log_in' => 'Σύνδεση',
        'create_account' => 'Δημιουργία λογαριασμού',
        'expired_title' => 'Αυτή η πρόσκληση δεν ισχύει πλέον',
        'expired_description' => 'Το workspace αυτής της πρόσκλησης διαγράφηκε. Ζητήστε νέα πρόσκληση από τον κάτοχο του λογαριασμού αν χρειάζεστε ακόμα πρόσβαση.',
        'expired_action' => 'Αρχική σελίδα',
    ],

];
