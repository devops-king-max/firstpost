<?php

declare(strict_types=1);

return [
    'failed' => 'Estas credenciales no coinciden con nuestros registros.',
    'password' => 'La contraseña proporcionada es incorrecta.',
    'throttle' => 'Demasiados intentos de inicio de sesión. Inténtalo de nuevo en :seconds segundos.',

    'flash' => [
        'welcome' => '¡Bienvenido a FirstPost!',
        'welcome_trial' => '¡Bienvenido a FirstPost! Tu prueba ha comenzado.',
    ],

    'or_continue_with' => 'O continuar con',
    'or_continue_with_email' => 'O continúa con correo',
    'google_login' => 'Iniciar sesión con Google',
    'google_signup' => 'Registrarse con Google',
    'github_login' => 'Iniciar sesión con GitHub',
    'social_no_account' => 'Todavía no hay ninguna cuenta con este correo de :provider. Pide al administrador de tu workspace que te cree una.',
    'google_email_not_verified' => 'Google no ha verificado este correo, así que no podemos iniciar sesión con él.',
    'github_signup' => 'Registrarse con GitHub',
    'github_email_unavailable' => 'No fue posible obtener tu correo de GitHub. Haz tu correo público en GitHub o concede el permiso de correo y vuelve a intentar.',

    'showcase' => [
        'title' => 'Planifica, publica y crece en todos tus canales desde un solo lugar',
        'description' => 'Programa publicaciones para todos tus canales sociales, trabájalas con tu equipo y descubre qué da resultados.',
        'points' => [
            'schedule' => 'Programa una semana de publicaciones en minutos',
            'collaborate' => 'Revisa y aprueba publicaciones con tu equipo',
            'insights' => 'Descubre qué publicaciones funcionan',
        ],
    ],

    'login' => [
        'title' => 'Inicia sesión en FirstPost',
        'page_title' => 'Iniciar sesión',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'show_password' => 'Mostrar contraseña',
        'hide_password' => 'Ocultar contraseña',
        'forgot_password' => '¿Olvidaste tu contraseña?',
        'remember_me' => 'Recuérdame',
        'submit' => 'Iniciar sesión',
        'no_account' => '¿No tienes una cuenta?',
        'sign_up' => 'Regístrate',
    ],

    'register' => [
        'title' => 'Crea una cuenta de FirstPost',
        'page_title' => 'Registro',
        'name' => 'Nombre',
        'name_placeholder' => 'Nombre completo',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'show_password' => 'Mostrar contraseña',
        'hide_password' => 'Ocultar contraseña',
        'submit' => 'Crear cuenta',
        'has_account' => '¿Ya tienes una cuenta?',
        'log_in' => 'Iniciar sesión',
        'password_requirements' => [
            'min' => 'Al menos :count caracteres',
            'mixed_case' => 'Mayúsculas y minúsculas',
            'number' => 'Al menos 1 número',
            'symbol' => 'Al menos 1 símbolo',
        ],
    ],

    'forgot_password' => [
        'title' => 'Olvidé mi contraseña',
        'description' => 'Introduce tu correo para recibir un enlace de restablecimiento',
        'page_title' => 'Olvidé mi contraseña',
        'email' => 'Correo electrónico',
        'submit' => 'Enviar enlace de restablecimiento',
        'return_to' => 'O vuelve a',
        'log_in' => 'iniciar sesión',
    ],

    'change_password' => [
        'page_title' => 'Elige tu contraseña',
        'title' => 'Elige tu propia contraseña',
        'description' => 'Iniciaste sesión con una contraseña de tu admin. Elige la tuya para continuar.',
        'email' => 'Correo electrónico',
        'password' => 'Nueva contraseña',
        'confirm_password' => 'Confirmar nueva contraseña',
        'submit' => 'Guardar contraseña',
        'sign_out' => 'Cerrar sesión',
        'same_as_temporary' => 'Elige una contraseña distinta de la que te dieron.',
        'required' => 'Elige tu propia contraseña antes de continuar.',
    ],

    'reset_password' => [
        'title' => 'Restablecer contraseña',
        'description' => 'Introduce tu nueva contraseña',
        'page_title' => 'Restablecer contraseña',
        'email' => 'Correo electrónico',
        'password' => 'Contraseña',
        'confirm_password' => 'Confirmar contraseña',
        'confirm_placeholder' => 'Confirmar contraseña',
        'submit' => 'Restablecer contraseña',
    ],

    'verify_email' => [
        'title' => 'Verificar correo',
        'description' => 'Verifica tu correo electrónico haciendo clic en el enlace que acabamos de enviarte.',
        'page_title' => 'Verificación de correo',
        'link_sent' => 'Se ha enviado un nuevo enlace de verificación al correo electrónico proporcionado durante el registro.',
        'resend' => 'Reenviar correo de verificación',
        'log_out' => 'Cerrar sesión',
    ],

    'accept_invite' => [
        'page_title' => 'Aceptar invitación',
        'title' => '¡Has sido invitado!',
        'description' => 'Has sido invitado a unirte al workspace :workspace.',
        'workspace' => 'Workspace',
        'your_role' => 'Tu rol',
        'email' => 'Correo electrónico',
        'accept' => 'Aceptar invitación',
        'decline' => 'Rechazar invitación',
        'login_prompt' => 'Inicia sesión o crea una cuenta para aceptar esta invitación.',
        'log_in' => 'Iniciar sesión',
        'create_account' => 'Crear cuenta',
        'expired_title' => 'Esta invitación ya no es válida',
        'expired_description' => 'El workspace de esta invitación fue eliminado. Pide al propietario de la cuenta una nueva invitación si aún necesitas acceso.',
        'expired_action' => 'Ir al inicio',
    ],

];
