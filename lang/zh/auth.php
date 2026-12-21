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

    'failed' => '这些凭据与我们的记录不匹配。',
    'password' => '提供的密码不正确。',
    'throttle' => '登录尝试次数过多，请在 :seconds 秒后重试。',

    'flash' => [
        'welcome' => '欢迎使用 FirstPost！',
        'welcome_trial' => '欢迎使用 FirstPost！你的试用已开始。',
    ],

    'or_continue_with' => '或使用以下方式继续',
    'or_continue_with_email' => '或使用邮箱继续',
    'google_login' => '使用 Google 登录',
    'google_signup' => '使用 Google 注册',
    'github_login' => '使用 GitHub 登录',
    'social_no_account' => '还没有账号使用这个 :provider 邮箱。请让工作区管理员为你创建账号。',
    'google_email_not_verified' => 'Google 尚未验证此邮箱地址，因此无法用它登录。',
    'github_signup' => '使用 GitHub 注册',
    'github_email_unavailable' => '无法从 GitHub 获取你的邮箱。请将你的 GitHub 邮箱设为公开，或授予邮箱权限后重试。',

    'showcase' => [
        'title' => '在一个地方规划、发布并拓展所有渠道',
        'description' => '为所有社交渠道安排帖子，与团队协作完善，并了解哪些内容带来成效。',
        'points' => [
            'schedule' => '几分钟安排好一周的帖子',
            'collaborate' => '与团队一起审核并批准帖子',
            'insights' => '了解哪些帖子带来成效',
        ],
    ],

    'login' => [
        'title' => '登录 FirstPost',
        'page_title' => '登录',
        'email' => '邮箱地址',
        'password' => '密码',
        'show_password' => '显示密码',
        'hide_password' => '隐藏密码',
        'forgot_password' => '忘记密码？',
        'remember_me' => '记住我',
        'submit' => '登录',
        'no_account' => '还没有账户？',
        'sign_up' => '注册',
    ],

    'register' => [
        'title' => '创建 FirstPost 账户',
        'page_title' => '注册',
        'name' => '姓名',
        'name_placeholder' => '全名',
        'email' => '邮箱地址',
        'password' => '密码',
        'show_password' => '显示密码',
        'hide_password' => '隐藏密码',
        'submit' => '创建账户',
        'has_account' => '已经有账户了？',
        'log_in' => '登录',
        'password_requirements' => [
            'min' => '至少 :count 个字符',
            'mixed_case' => '包含大小写字母',
            'number' => '至少 1 个数字',
            'symbol' => '至少 1 个符号',
        ],
    ],

    'forgot_password' => [
        'title' => '忘记密码',
        'description' => '输入你的邮箱以接收密码重置链接',
        'page_title' => '忘记密码',
        'email' => '邮箱地址',
        'submit' => '发送密码重置链接',
        'return_to' => '或者，返回',
        'log_in' => '登录',
    ],

    'change_password' => [
        'page_title' => '设置密码',
        'title' => '设置你自己的密码',
        'description' => '你使用的是管理员提供的密码登录。请设置自己的密码以继续。',
        'email' => '邮箱',
        'password' => '新密码',
        'confirm_password' => '确认新密码',
        'submit' => '保存密码',
        'sign_out' => '退出登录',
        'same_as_temporary' => '请设置一个与所给密码不同的密码。',
        'required' => '请先设置你自己的密码再继续。',
    ],

    'reset_password' => [
        'title' => '重置密码',
        'description' => '请在下方输入你的新密码',
        'page_title' => '重置密码',
        'email' => '邮箱',
        'password' => '密码',
        'confirm_password' => '确认密码',
        'confirm_placeholder' => '确认密码',
        'submit' => '重置密码',
    ],

    'verify_email' => [
        'title' => '验证邮箱',
        'description' => '请点击我们刚刚发送到你邮箱的链接以验证你的邮箱地址。',
        'page_title' => '邮箱验证',
        'link_sent' => '新的验证链接已发送至你注册时填写的邮箱地址。',
        'resend' => '重新发送验证邮件',
        'log_out' => '退出登录',
    ],

    'accept_invite' => [
        'page_title' => '接受邀请',
        'title' => '你收到了一份邀请！',
        'description' => '你被邀请加入 :workspace 工作区。',
        'workspace' => '工作区',
        'your_role' => '你的角色',
        'email' => '邮箱',
        'accept' => '接受邀请',
        'decline' => '拒绝邀请',
        'login_prompt' => '登录或创建账户以接受此邀请。',
        'log_in' => '登录',
        'create_account' => '创建账户',
        'expired_title' => '此邀请已失效',
        'expired_description' => '该邀请对应的工作区已被删除。如仍需访问，请向账户所有者索取新邀请。',
        'expired_action' => '返回首页',
    ],

];
