<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => "Questo post deve essere approvato da :email, che riceverà un'email con un pulsante per approvarlo. Non puoi approvarlo tu.",
        'no_requester' => 'Non troviamo la persona che ha inviato questo post in approvazione.',
    ],
    'when' => [
        'queue' => 'Al prossimo orario di pubblicazione del canale',
        'now' => "Subito dopo l'approvazione",
    ],
    'mail' => [
        'subject' => ':name ti chiede di approvare un post',
        'title' => 'Un post attende la tua approvazione',
        'intro' => ':name ha inviato questo post in :workspace. Non verrà pubblicato finché non lo approvi.',
        'channel' => 'Canale',
        'when' => 'Quando viene pubblicato',
        'content' => 'Contenuto',
        'no_text' => '(Il post non ha testo)',
        'button' => 'Rivedi e approva',
        'note' => 'Il link vale 14 giorni e non serve un account.',
    ],
    'decided' => [
        'subject_approved' => 'Il tuo post è stato approvato',
        'subject_rejected' => 'Sono state richieste modifiche al tuo post',
        'feedback' => 'Feedback di chi approva',
        'open' => 'Apri FirstPost',
    ],
    'page' => [
        'title' => 'Approva un post',
        'heading' => 'Approva un post',
        'intro' => 'Rivedi il post qui sotto, poi approvalo per pubblicarlo o chiedi delle modifiche.',
        'feedback_label' => 'Feedback',
        'feedback_hint' => 'obbligatorio se chiedi modifiche',
        'feedback_placeholder' => "Cosa va cambiato? L'autore riceverà questo feedback.",
        'approve' => 'Approva',
        'reject' => 'Chiedi modifiche',
        'feedback_required' => "Scrivi un feedback così l'autore sa cosa cambiare.",
        'already' => 'Questo post è già stato gestito o il link è scaduto, quindi non puoi più decidere.',
        'approved' => 'Approvato. Il post verrà pubblicato: :when.',
        'rejected' => "Rimandato all'autore con il tuo feedback.",
        'failed' => 'Impossibile approvare: :message',
    ],
    'settings' => [
        'toggle' => "Chi approva dà l'ok prima della pubblicazione",
        'hint' => "Se attivo, ogni post o programmazione (dall'app, dall'API o da MCP) viene inviato solo dopo che chi approva dà l'ok via email.",
        'needs_email' => "Imposta qui sopra l'email di chi approva per usare questa opzione.",
    ],
];
