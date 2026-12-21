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

    'failed' => 'Essas credenciais não correspondem aos nossos registros.',
    'password' => 'A senha fornecida está incorreta.',
    'throttle' => 'Muitas tentativas de login. Por favor, tente novamente em :seconds segundos.',

    'flash' => [
        'welcome' => 'Bem-vindo ao FirstPost!',
        'welcome_trial' => 'Bem-vindo ao FirstPost! Seu período de teste começou.',
    ],

    'or_continue_with' => 'Ou continue com',
    'or_continue_with_email' => 'Ou continue com e-mail',
    'google_login' => 'Entrar com Google',
    'google_signup' => 'Cadastrar com Google',
    'github_login' => 'Entrar com GitHub',
    'social_no_account' => 'Ainda não existe conta com este e-mail do :provider. Peça ao administrador do seu workspace para criar uma para você.',
    'google_email_not_verified' => 'O Google não verificou este e-mail, então não podemos entrar com ele.',
    'github_signup' => 'Cadastrar com GitHub',
    'github_email_unavailable' => 'Não foi possível obter seu e-mail do GitHub. Torne seu e-mail público ou conceda a permissão de e-mail e tente novamente.',

    'showcase' => [
        'title' => 'Planeje, publique e cresça em todos os canais em um só lugar',
        'description' => 'Agende posts para todos os seus canais sociais, trabalhe neles com sua equipe e veja o que traz resultado.',
        'points' => [
            'schedule' => 'Agende uma semana de posts em minutos',
            'collaborate' => 'Revise e aprove posts com sua equipe',
            'insights' => 'Veja quais posts trazem resultado',
        ],
    ],

    'login' => [
        'title' => 'Entrar no FirstPost',
        'page_title' => 'Entrar',
        'email' => 'Endereço de email',
        'password' => 'Senha',
        'show_password' => 'Mostrar senha',
        'hide_password' => 'Esconder senha',
        'forgot_password' => 'Esqueceu a senha?',
        'remember_me' => 'Lembrar de mim',
        'submit' => 'Entrar',
        'no_account' => 'Não tem uma conta?',
        'sign_up' => 'Cadastre-se',
    ],

    'register' => [
        'title' => 'Criar uma conta no FirstPost',
        'page_title' => 'Cadastro',
        'name' => 'Nome',
        'name_placeholder' => 'Nome completo',
        'email' => 'Endereço de email',
        'password' => 'Senha',
        'show_password' => 'Mostrar senha',
        'hide_password' => 'Esconder senha',
        'submit' => 'Criar conta',
        'has_account' => 'Já tem uma conta?',
        'log_in' => 'Entrar',
        'password_requirements' => [
            'min' => 'Pelo menos :count caracteres',
            'mixed_case' => 'Letras maiúsculas e minúsculas',
            'number' => 'Pelo menos 1 número',
            'symbol' => 'Pelo menos 1 símbolo',
        ],
    ],

    'forgot_password' => [
        'title' => 'Esqueceu a senha',
        'description' => 'Digite seu email para receber um link de redefinição de senha',
        'page_title' => 'Esqueceu a senha',
        'email' => 'Endereço de email',
        'submit' => 'Enviar link de redefinição',
        'return_to' => 'Ou, volte para',
        'log_in' => 'entrar',
    ],

    'change_password' => [
        'page_title' => 'Escolha sua senha',
        'title' => 'Escolha sua própria senha',
        'description' => 'Você entrou com uma senha do seu admin. Escolha a sua para continuar.',
        'email' => 'Email',
        'password' => 'Nova senha',
        'confirm_password' => 'Confirmar nova senha',
        'submit' => 'Salvar senha',
        'sign_out' => 'Sair',
        'same_as_temporary' => 'Escolha uma senha diferente da que você recebeu.',
        'required' => 'Escolha sua própria senha antes de continuar.',
    ],

    'reset_password' => [
        'title' => 'Redefinir senha',
        'description' => 'Por favor, digite sua nova senha abaixo',
        'page_title' => 'Redefinir senha',
        'email' => 'E-mail',
        'password' => 'Senha',
        'confirm_password' => 'Confirmar Senha',
        'confirm_placeholder' => 'Confirmar senha',
        'submit' => 'Redefinir senha',
    ],

    'verify_email' => [
        'title' => 'Verificar email',
        'description' => 'Por favor, verifique seu endereço de email clicando no link que acabamos de enviar.',
        'page_title' => 'Verificação de email',
        'link_sent' => 'Um novo link de verificação foi enviado para o endereço de email que você forneceu durante o cadastro.',
        'resend' => 'Reenviar email de verificação',
        'log_out' => 'Sair',
    ],

    'accept_invite' => [
        'page_title' => 'Aceitar Convite',
        'title' => 'Você foi convidado!',
        'description' => 'Você foi convidado para participar do workspace :workspace.',
        'workspace' => 'Workspace',
        'your_role' => 'Seu cargo',
        'email' => 'E-mail',
        'accept' => 'Aceitar Convite',
        'decline' => 'Recusar Convite',
        'login_prompt' => 'Entre ou crie uma conta para aceitar este convite.',
        'log_in' => 'Entrar',
        'create_account' => 'Criar Conta',
        'expired_title' => 'Este convite não é mais válido',
        'expired_description' => 'O workspace deste convite foi excluído. Peça ao dono da conta um novo convite se ainda precisar de acesso.',
        'expired_action' => 'Ir para o início',
    ],

];
