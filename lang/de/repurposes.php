<?php

declare(strict_types=1);

return [
    'title' => 'Video-Weiterleitung',
    'new' => 'Neue Video-Weiterleitung',

    'flow' => [
        'no_source' => 'Kein Quellkonto',
        'no_destinations' => 'Noch kein Ziel',
    ],

    'publish_mode' => [
        'title' => 'Veröffentlichung',

        'description' => 'Was passiert, wenn ein neuer Beitrag auftaucht.',
    ],

    'publish_modes' => [
        'publish' => 'Automatisch veröffentlichen',

        'publish_hint' => 'Jeder neue Beitrag wird eingeplant, sobald er gefunden wird.',

        'draft' => 'Als Entwurf anlegen',

        'draft_hint' => 'Jeder neue Beitrag wird hier zum Entwurf, den du prüfen und veröffentlichen kannst.',
    ],

    'formats' => [
        'reel' => 'Reels',
        'video' => 'Videos',
        'story' => 'Stories',
    ],

    'source' => [
        'title' => 'Quelle',
        'description' => 'FirstPost beobachtet dieses Konto auf neue Beiträge im unten gewählten Format.',
        'watch_label' => 'Beobachten',
        'watch_description' => 'Die Art von Beitrag, die einen Repost auslöst.',
        'needs_reconnect' => 'Neu verbinden nötig',
    ],

    'summary' => [
        'sentence' => 'Jedes neue :format, das du auf :source postest, wird auf :destinations erneut veröffentlicht.',
        'no_destinations' => 'Jedes neue :format auf :source wartet noch auf ein Ziel.',
        'no_source' => 'Diese Automatisierung hat kein Quellkonto mehr. Wähle eines aus, um sie neu zu starten.',
    ],

    'empty' => [
        'title' => 'Noch keine Video-Weiterleitung eingerichtet',
        'description' => 'FirstPost beobachtet das gewählte Konto und veröffentlicht jeden neuen Beitrag auf den ausgewählten Netzwerken erneut.',
    ],

    'table' => [
        'published' => 'Repliziert',
        'last_polled' => 'Zuletzt geprüft',
    ],

    'status' => [
        'draft' => 'Entwurf',
        'active' => 'Aktiv',
        'paused' => 'Pausiert',
        'disabled' => 'Deaktiviert',
    ],

    'create' => [
        'title' => 'Neue Video-Weiterleitung',
        'description' => 'Wähle das Konto, das FirstPost beobachten soll. Die Ziele wählst du im nächsten Schritt.',
        'source_label' => 'Quellkonto',
        'source_placeholder' => 'Konto auswählen',
        'source_search' => 'Konten suchen',
        'source_empty' => 'Kein Konto gefunden.',
        'source_placeholder' => 'Konto auswählen',
        'no_accounts' => 'Verbinde zuerst ein Instagram- oder Facebook-Konto. Nur diese können Quelle sein, weil nur sie den Download des Videos erlauben.',
        'submit' => 'Erstellen',
        'connect' => 'Konto verbinden',
    ],

    'show' => [
        'title' => 'Video-Weiterleitung',
        'saving' => 'Wird gespeichert...',
        'saved' => 'Gespeichert',
    ],

    'tabs' => [
        'configuration' => 'Konfiguration',
        'activity' => 'Aktivität',
        'settings' => 'Einstellungen',
    ],

    'destinations' => [
        'title' => 'Ziele',
        'description' => 'Wähle die Konten, die es erhalten. Jedes veröffentlicht im Format deiner Wahl.',
        'hint' => 'Der Text wird nur dann pro Netzwerk angepasst, wenn er dessen Limit überschreitet.',
        'none_available' => 'In diesem Workspace ist noch kein weiteres Konto verbunden.',
        'publish_as' => 'Veröffentlichen als',
    ],

    'status_card' => [
        'title' => 'Status',
        'activate' => 'Aktivieren',
        'pause' => 'Pausieren',
        'resume' => 'Fortsetzen',
        'disable' => 'Deaktivieren',
        'watermark' => 'Beobachtet seit',
        'last_polled' => 'Zuletzt geprüft',
        'draft_hint' => 'Wähle mindestens ein Ziel und aktiviere dann. Nur Beiträge nach der Aktivierung werden repliziert.',
        'active_hint' => 'FirstPost prüft dieses Konto regelmäßig und repliziert jeden neuen Beitrag.',
        'paused_hint' => 'Die Prüfungen pausieren. Beim Fortsetzen geht es dort weiter, wo es aufgehört hat, nichts geht verloren.',
        'disabled_hint' => 'Ausgeschaltet. Beim erneuten Aktivieren beginnt es von vorn: Was du währenddessen gepostet hast, bleibt außen vor.',
    ],

    'items' => [
        'source' => 'Original',
        'published_at' => 'Gepostet',
        'status' => 'Status',
        'detail' => 'Detail',
        'posts' => 'Repliziert auf',
        'view_original' => 'Original ansehen',
        'original_from' => 'Original vom :date',
        'empty' => [
            'title' => 'Noch nichts',
            'description' => 'Beiträge, die dieses Konto außerhalb von FirstPost veröffentlicht, erscheinen hier.',
        ],
        'open_post' => 'Beitrag öffnen',
        'statuses' => [
            'pending' => 'In Warteschlange',
            'processing' => 'Wird verarbeitet',
            'published' => 'Repliziert',
            'drafted' => 'Entwurf',
            'skipped' => 'Übersprungen',
            'failed' => 'Fehlgeschlagen',
        ],
        'reasons' => [
            'published_via_trypost' => 'Bereits über FirstPost veröffentlicht',
            'media_url_missing' => 'Das Netzwerk hat keine herunterladbare Datei bereitgestellt, meist wegen urheberrechtlich geschütztem Audio',
            'download_failed' => 'Das Video konnte nicht heruntergeladen werden',
            'post_creation_failed' => 'Die Beiträge konnten nicht erstellt werden',
            'no_usable_destinations' => 'Kein Ziel war zum Veröffentlichen verfügbar',
        ],
    ],

    'menu' => [
        'label' => 'Weitere Aktionen',
    ],

    'danger' => [
        'title' => 'Diese Video-Weiterleitung löschen',
        'description' => 'Die Prüfungen stoppen sofort. Bereits erstellte Beiträge bleiben in deinem Kalender.',
        'delete' => 'Video-Weiterleitung löschen',
    ],

    'health' => [
        'stopped_itself' => 'Von selbst gestoppt – öffnen, um zu sehen warum',
        'source_missing' => 'Die Replikation pausiert: Diese Automatisierung hat kein Quellkonto. Wähle eines und setze sie fort.',
        'source_unusable' => 'Die Replikation pausiert: Das überwachte Konto muss neu verbunden werden.',
        'no_destinations' => 'Die Replikation pausiert: Kein Ziel verfügbar. Füge eines hinzu und setze sie fort.',
        'ready' => 'Das Problem ist behoben. Setze diese Automatisierung fort, um wieder zu replizieren.',
    ],

    'errors' => [
        'source_already_used' => 'Dieses Konto speist bereits eine andere Video-Weiterleitung. Bearbeite stattdessen jene.',
        'source_missing' => 'Wähle ein Konto zur Überwachung aus, bevor du diese Automatisierung startest.',
        'source_unusable' => 'Verbinde das überwachte Konto erneut, bevor du diese Automatisierung startest.',
        'destinations_required' => 'Wähle vor dem Aktivieren mindestens ein Ziel.',
        'destination_needs_video' => 'Dieses Format kann kein Video tragen.',
        'destination_not_supported' => 'Google Business kann kein Ziel sein: Die Beiträge unterstützen kein Video.',
        'only_paused_resumes' => 'Nur eine pausierte Video-Weiterleitung kann fortgesetzt werden.',
        'only_active_pauses' => 'Nur eine aktive Video-Weiterleitung kann pausiert werden.',
        'only_running_disables' => 'Nur eine laufende Video-Weiterleitung kann deaktiviert werden.',
        'only_idle_activates' => 'Nur ein Entwurf oder eine deaktivierte Video-Weiterleitung kann aktiviert werden.',
        'destination_unavailable' => 'Dieses Zielkonto ist nicht mehr verfügbar.',
        'destination_is_source' => 'Dieses Ziel ist das Konto, das diese Video-Weiterleitung beobachtet.',
        'source_unavailable' => 'Dieses Quellkonto ist nicht mehr verfügbar.',
        'action_failed' => 'Etwas ist schiefgelaufen. Prüfe das Formular und versuche es erneut.',
    ],
];
