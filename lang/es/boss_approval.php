<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Esta publicación necesita la aprobación de :email. Recibirá un email con un botón para aprobarla; no puedes aprobarla tú.',
        'no_requester' => 'No encontramos a la persona que envió esta publicación para aprobar.',
    ],
    'when' => [
        'queue' => 'En el próximo horario de publicación del canal',
        'now' => 'En cuanto el responsable la apruebe',
    ],
    'mail' => [
        'subject' => ':name te pide que apruebes una publicación',
        'title' => 'Una publicación necesita tu aprobación',
        'intro' => ':name envió esta publicación en :workspace. No saldrá hasta que la apruebes.',
        'channel' => 'Canal',
        'when' => 'Cuándo sale',
        'content' => 'Contenido',
        'no_text' => '(La publicación no tiene texto)',
        'button' => 'Revisar y aprobar',
        'note' => 'El enlace funciona durante 14 días y no necesita cuenta.',
    ],
    'decided' => [
        'subject_approved' => 'Tu publicación fue aprobada',
        'subject_rejected' => 'Se pidieron cambios en tu publicación',
        'feedback' => 'Comentarios del responsable',
        'open' => 'Abrir FirstPost',
    ],
    'page' => [
        'title' => 'Aprobar una publicación',
        'heading' => 'Aprobar una publicación',
        'intro' => 'Revisa la publicación de abajo y apruébala para que salga o pide cambios.',
        'feedback_label' => 'Comentarios',
        'feedback_hint' => 'obligatorio al pedir cambios',
        'feedback_placeholder' => '¿Qué debería cambiar? El autor recibirá estos comentarios.',
        'approve' => 'Aprobar',
        'reject' => 'Pedir cambios',
        'feedback_required' => 'Escribe un comentario para que el autor sepa qué cambiar.',
        'already' => 'Esta publicación ya se gestionó o el enlace caducó, así que ya no se puede decidir.',
        'approved' => 'Aprobada. La publicación sale: :when.',
        'rejected' => 'Devuelta al autor con tus comentarios.',
        'failed' => 'No se pudo aprobar: :message',
    ],
    'settings' => [
        'toggle' => 'El responsable aprueba antes de publicar',
        'hint' => 'Si está activado, cada publicación o programación (desde la app, la API o MCP) solo se envía después de que el responsable la apruebe por email.',
        'needs_email' => 'Indica arriba el email del responsable para usar esto.',
    ],
];
