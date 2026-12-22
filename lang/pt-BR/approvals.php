<?php

declare(strict_types=1);

return [
    'nav' => 'Aprovações',
    'title_approver' => 'Aprovar posts',
    'title_staff' => 'Feedback do gestor',
    'subtitle_approver' => 'Revise, edite e comente o que está aguardando. Os itens aprovados são agendados nos canais automaticamente.',
    'subtitle_staff' => 'O resultado da aprovação e o feedback sobre o que você enviou.',
    'no_approver' => 'Ainda não há aprovador. Vá em Configurações → Workspace e informe o e-mail da conta do gestor.',
    'empty_approver' => 'Nada aguardando sua aprovação.',
    'empty_staff' => 'Você ainda não enviou nada para aprovação.',
    'group' => [
        'pending' => 'Aguardando aprovação',
        'decided' => 'Decididos',
    ],
    'status' => [
        'pending' => 'Pendente',
        'approved' => 'Aprovado',
        'rejected' => 'Precisa de ajustes',
    ],
    'kind' => [
        'idea' => 'Ideia',
        'post' => 'Post',
        'plan' => 'Plano de conteúdo',
    ],
    'title_placeholder' => 'Título',
    'feedback_placeholder' => 'Comentário ou feedback para a equipe (obrigatório ao devolver)',
    'approve' => 'Aprovar e agendar',
    'reject' => 'Devolver para ajustes',
    'edited' => 'O gestor editou este conteúdo',
    'feedback_label' => 'Feedback do gestor',
    'planned_for' => 'Previsto para :time',
    'planned_passed' => 'O horário previsto já passou. Se você aprovar, a publicação vai para o próximo horário livre do canal.',
    'approve_selected' => 'Aprovar seleção (:count)',
    'select_all' => 'Selecionar tudo',
    'select' => 'Selecionar este item',
    'bulk_failed' => 'Não aprovados: :count. O motivo aparece em cada item.',
    'plan_time_passed' => 'O horário previsto já passou. Se você aprovar, o post fica como rascunho até a equipe definir outro horário.',
];
