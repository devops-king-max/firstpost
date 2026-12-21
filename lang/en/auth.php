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

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'flash' => [
        'welcome' => 'Welcome to FirstPost!',
        'welcome_trial' => 'Welcome to FirstPost! Your trial has started.',
    ],

    'or_continue_with' => 'Or continue with',
    'or_continue_with_email' => 'Or continue with email',
    'google_login' => 'Log in with Google',
    'google_signup' => 'Sign up with Google',
    'github_login' => 'Log in with GitHub',
    'social_no_account' => 'No account uses this :provider email yet. Ask your workspace admin to create one for you.',
    'google_email_not_verified' => 'Google hasn\'t verified this email address, so we can\'t sign you in with it.',
    'github_signup' => 'Sign up with GitHub',
    'github_email_unavailable' => 'Unable to retrieve your email from GitHub. Make your GitHub email public or grant the email scope, then try again.',

    'showcase' => [
        'title' => 'Plan, publish and grow every channel from one place',
        'description' => 'Schedule posts for all your social channels, work on them with your team and see what brings results.',
        'points' => [
            'schedule' => 'Schedule a week of posts in minutes',
            'collaborate' => 'Review and approve posts with your team',
            'insights' => 'See which posts bring results',
        ],
    ],

    'login' => [
        'title' => 'Log in to FirstPost',
        'page_title' => 'Log in',
        'email' => 'Email address',
        'password' => 'Password',
        'show_password' => 'Show password',
        'hide_password' => 'Hide password',
        'forgot_password' => 'Forgot password?',
        'remember_me' => 'Remember me',
        'submit' => 'Log in',
        'no_account' => "Don't have an account?",
        'sign_up' => 'Sign up',
    ],

    'register' => [
        'title' => 'Create a FirstPost account',
        'page_title' => 'Register',
        'name' => 'Name',
        'name_placeholder' => 'Full name',
        'email' => 'Email address',
        'password' => 'Password',
        'show_password' => 'Show password',
        'hide_password' => 'Hide password',
        'submit' => 'Create account',
        'has_account' => 'Already have an account?',
        'log_in' => 'Log in',
        'password_requirements' => [
            'min' => 'At least :count characters',
            'mixed_case' => 'Upper and lowercase letters',
            'number' => 'At least 1 number',
            'symbol' => 'At least 1 symbol',
        ],
    ],

    'forgot_password' => [
        'title' => 'Forgot password',
        'description' => 'Enter your email to receive a password reset link',
        'page_title' => 'Forgot password',
        'email' => 'Email address',
        'submit' => 'Email password reset link',
        'return_to' => 'Or, return to',
        'log_in' => 'log in',
    ],

    'change_password' => [
        'page_title' => 'Choose your password',
        'title' => 'Choose your own password',
        'description' => 'You signed in with a password from your admin. Choose your own to continue.',
        'email' => 'Email',
        'password' => 'New password',
        'confirm_password' => 'Confirm new password',
        'submit' => 'Save password',
        'sign_out' => 'Sign out',
        'same_as_temporary' => 'Choose a password different from the one you were given.',
        'required' => 'Choose your own password before you continue.',
    ],

    'reset_password' => [
        'title' => 'Reset password',
        'description' => 'Please enter your new password below',
        'page_title' => 'Reset password',
        'email' => 'Email',
        'password' => 'Password',
        'confirm_password' => 'Confirm Password',
        'confirm_placeholder' => 'Confirm password',
        'submit' => 'Reset password',
    ],

    'verify_email' => [
        'title' => 'Verify email',
        'description' => 'Please verify your email address by clicking on the link we just emailed to you.',
        'page_title' => 'Email verification',
        'link_sent' => 'A new verification link has been sent to the email address you provided during registration.',
        'resend' => 'Resend verification email',
        'log_out' => 'Log out',
    ],

    'accept_invite' => [
        'page_title' => 'Accept Invite',
        'title' => "You've been invited!",
        'description' => "You've been invited to join the :workspace workspace.",
        'workspace' => 'Workspace',
        'your_role' => 'Your role',
        'email' => 'Email',
        'accept' => 'Accept Invite',
        'decline' => 'Decline Invite',
        'login_prompt' => 'Log in or create an account to accept this invite.',
        'log_in' => 'Log in',
        'create_account' => 'Create Account',
        'expired_title' => 'This invite is no longer valid',
        'expired_description' => 'The workspace for this invite was deleted. Ask the account owner for a new invite if you still need access.',
        'expired_action' => 'Go to home',
    ],

];
