<?php

declare(strict_types=1);

return [
    'errors' => [
        'only_approver' => 'Este post precisa da aprovação de :email. Essa pessoa vai receber um e-mail com o botão de aprovar; você não pode aprová-lo.',
        'no_requester' => 'Não encontramos a pessoa que enviou este post para aprovação.',
    ],
    'when' => [
        'queue' => 'No próximo horário de publicação do canal',
        'now' => 'Assim que o aprovador disser sim',
    ],
    'mail' => [
        'subject' => ':name pede sua aprovação para um post',
        'title' => 'Um post precisa da sua aprovação',
        'intro' => ':name enviou este post em :workspace. Ele só será publicado depois que você aprovar.',
        'channel' => 'Canal',
        'when' => 'Quando será publicado',
        'content' => 'Conteúdo',
        'no_text' => '(O post não tem texto)',
        'button' => 'Revisar e aprovar',
        'note' => 'O link vale por 14 dias e não exige conta.',
    ],
    'decided' => [
        'subject_approved' => 'Seu post foi aprovado',
        'subject_rejected' => 'Pediram ajustes no seu post',
        'feedback' => 'Feedback do aprovador',
        'open' => 'Abrir o FirstPost',
    ],
    'page' => [
        'title' => 'Aprovar um post',
        'heading' => 'Aprovar um post',
        'intro' => 'Revise o post abaixo e aprove para publicar ou peça ajustes.',
        'feedback_label' => 'Feedback',
        'feedback_hint' => 'obrigatório ao pedir ajustes',
        'feedback_placeholder' => 'O que deve mudar? O autor vai receber este feedback.',
        'approve' => 'Aprovar',
        'reject' => 'Pedir ajustes',
        'feedback_required' => 'Escreva um feedback para o autor saber o que mudar.',
        'already' => 'Este post já foi tratado ou o link expirou, então não dá mais para decidir.',
        'approved' => 'Aprovado. O post será publicado: :when.',
        'rejected' => 'Devolvido ao autor com seu feedback.',
        'failed' => 'Não foi possível aprovar: :message',
    ],
    'settings' => [
        'toggle' => 'Aprovador valida antes de publicar',
        'hint' => 'Quando ativado, todo post ou agendamento (pelo app, pela API ou pelo MCP) só é enviado depois que o aprovador disser sim por e-mail.',
        'needs_email' => 'Informe o e-mail do aprovador acima para usar isto.',
    ],
];
