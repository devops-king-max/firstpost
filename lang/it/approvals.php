<?php

declare(strict_types=1);

return [
    'nav' => 'Approvazioni',
    'title_approver' => 'Approva i post',
    'title_staff' => 'Feedback del responsabile',
    'subtitle_approver' => 'Rivedi, modifica e commenta ciò che è in attesa. I contenuti approvati vengono programmati automaticamente sui loro canali.',
    'subtitle_staff' => "L'esito dell'approvazione e il feedback su ciò che hai inviato.",
    'no_approver' => "Non c'è ancora nessuno che approva. Vai in Impostazioni → Workspace e inserisci l'email dell'account del responsabile.",
    'empty_approver' => 'Nulla in attesa della tua approvazione.',
    'empty_staff' => 'Non hai ancora inviato nulla in approvazione.',
    'group' => [
        'pending' => 'In attesa di approvazione',
        'decided' => 'Decisi',
    ],
    'status' => [
        'pending' => 'In attesa',
        'approved' => 'Approvato',
        'rejected' => 'Da modificare',
    ],
    'kind' => [
        'idea' => 'Idea',
        'post' => 'Post',
        'plan' => 'Piano dei contenuti',
    ],
    'title_placeholder' => 'Titolo',
    'feedback_placeholder' => 'Commento o feedback per il team (obbligatorio se rimandi indietro)',
    'approve' => 'Approva e programma',
    'reject' => 'Rimanda per modifiche',
    'edited' => 'Il responsabile ha modificato questo contenuto',
    'feedback_label' => 'Feedback del responsabile',
    'planned_for' => 'Previsto per :time',
    'planned_passed' => 'L’orario previsto è passato. Se approvi, il post va nel prossimo slot libero degli orari del canale.',
    'approve_selected' => 'Approva selezionati (:count)',
    'select_all' => 'Seleziona tutto',
    'select' => 'Seleziona questo elemento',
    'bulk_failed' => 'Non approvati: :count. Il motivo è indicato su ogni elemento.',
    'plan_time_passed' => 'L\'orario previsto è passato. Se approvi, il post resta una bozza finché il team non imposta un nuovo orario.',
];
