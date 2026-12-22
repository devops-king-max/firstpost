<?php

declare(strict_types=1);

return [
    'nav' => 'Aprobaciones',
    'title_approver' => 'Aprobar publicaciones',
    'title_staff' => 'Comentarios del responsable',
    'subtitle_approver' => 'Revisa, edita y comenta lo que está pendiente. Lo aprobado se programa automáticamente en sus canales.',
    'subtitle_staff' => 'El resultado de la aprobación y los comentarios sobre lo que enviaste.',
    'no_approver' => 'Aún no hay responsable de aprobación. Ve a Configuración → Workspace e introduce el email de la cuenta del responsable.',
    'empty_approver' => 'No hay nada pendiente de tu aprobación.',
    'empty_staff' => 'Aún no has enviado nada para aprobar.',
    'group' => [
        'pending' => 'Pendiente de aprobación',
        'decided' => 'Decidido',
    ],
    'status' => [
        'pending' => 'Pendiente',
        'approved' => 'Aprobado',
        'rejected' => 'Requiere cambios',
    ],
    'kind' => [
        'idea' => 'Idea',
        'post' => 'Publicación',
        'plan' => 'Plan de contenido',
    ],
    'title_placeholder' => 'Título',
    'feedback_placeholder' => 'Comentario para el equipo (obligatorio al devolverlo)',
    'approve' => 'Aprobar y programar',
    'reject' => 'Devolver para cambios',
    'edited' => 'El responsable editó este contenido',
    'feedback_label' => 'Comentarios del responsable',
    'planned_for' => 'Previsto para :time',
    'planned_passed' => 'La hora prevista ya pasó. Si lo apruebas, la publicación irá al siguiente hueco libre del horario del canal.',
    'approve_selected' => 'Aprobar selección (:count)',
    'select_all' => 'Seleccionar todo',
    'select' => 'Seleccionar este elemento',
    'bulk_failed' => 'No se pudieron aprobar: :count. El motivo aparece en cada elemento.',
    'plan_time_passed' => 'La hora prevista ya pasó. Si la apruebas, la publicación queda como borrador hasta que el equipo fije otra hora.',
];
