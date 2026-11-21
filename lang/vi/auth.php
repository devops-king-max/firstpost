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

    'failed' => 'Thông tin đăng nhập không khớp với dữ liệu của chúng tôi.',
    'password' => 'Mật khẩu không đúng.',
    'throttle' => 'Bạn đã thử đăng nhập quá nhiều lần. Vui lòng thử lại sau :seconds giây.',

    'flash' => [
        'welcome' => 'Chào mừng bạn đến với FirstPost!',
        'welcome_trial' => 'Chào mừng bạn đến với FirstPost! Bản dùng thử của bạn đã bắt đầu.',
    ],

    'legal' => 'Khi tiếp tục, bạn đồng ý với <a href=":terms_url" target="_blank">Điều khoản dịch vụ</a> và <a href=":privacy_url" target="_blank">Chính sách quyền riêng tư</a> của chúng tôi.',

    'reviews' => [
        'eyebrow' => '5/5 trên G2',
        'heading' => 'Được những người đăng bài mỗi ngày yêu thích',
        'paulo_dantas' => [
            'role' => 'Nhà sáng lập, chatadv.com.br',
            'quote' => 'Sự đơn giản khi tạo, sắp xếp và phân phối nội dung trên mọi mạng xã hội. Với MCP, chúng tôi có thể dùng AI mình thích như Claude hoặc ChatGPT để tạo nội dung và lên lịch ngay từ đó.',
        ],
        'diego' => [
            'role' => 'Giám đốc điều hành, Globalfy.com',
            'quote' => 'Tôi thích cách TryPost dễ dùng. Tôi có thể tạo bài ngay trong Claude, rồi dùng MCP để đăng và lên lịch cho tương lai. Tôi thiết lập chỉ trong năm phút.',
        ],
        'luiz' => [
            'role' => 'Nhà sáng tạo nội dung',
            'quote' => 'Tôi rất thích việc kết nối các công cụ và tác nhân AI của mình, rồi chỉ trong vài phút lên lịch đăng bài trên 9 nền tảng mạng xã hội thật dễ dàng.',
        ],
        'pedro' => [
            'role' => 'Nhà sáng lập, templated.io',
            'quote' => 'Rất dễ dùng và tích hợp. Với MCP, tôi chỉ cần giao diện để kết nối các tài khoản mạng xã hội.',
        ],
        'paulo_castellano' => [
            'role' => 'Nhà sáng lập, changelogfy.com',
            'quote' => 'Tôi rất thích tích hợp MCP vì nó giúp tôi sắp xếp mọi tài khoản mạng xã hội ngay từ Claude hoặc ChatGPT.',
        ],
    ],

    'or_continue_with' => 'Hoặc tiếp tục với',
    'or_continue_with_email' => 'Hoặc tiếp tục với email',
    'google_login' => 'Đăng nhập bằng Google',
    'google_signup' => 'Đăng ký bằng Google',
    'github_login' => 'Đăng nhập bằng GitHub',
    'github_signup' => 'Đăng ký bằng GitHub',
    'github_email_unavailable' => 'Không thể lấy email của bạn từ GitHub. Hãy để email GitHub ở chế độ công khai hoặc cấp quyền email, rồi thử lại.',

    'login' => [
        'title' => 'Đăng nhập FirstPost',
        'page_title' => 'Đăng nhập',
        'email' => 'Địa chỉ email',
        'password' => 'Mật khẩu',
        'show_password' => 'Hiện mật khẩu',
        'hide_password' => 'Ẩn mật khẩu',
        'forgot_password' => 'Quên mật khẩu?',
        'remember_me' => 'Ghi nhớ tôi',
        'submit' => 'Đăng nhập',
        'no_account' => 'Chưa có tài khoản?',
        'sign_up' => 'Đăng ký',
    ],

    'register' => [
        'title' => 'Tạo tài khoản FirstPost',
        'page_title' => 'Đăng ký',
        'name' => 'Tên',
        'name_placeholder' => 'Họ và tên',
        'email' => 'Địa chỉ email',
        'password' => 'Mật khẩu',
        'show_password' => 'Hiện mật khẩu',
        'hide_password' => 'Ẩn mật khẩu',
        'submit' => 'Tạo tài khoản',
        'has_account' => 'Đã có tài khoản?',
        'log_in' => 'Đăng nhập',
        'password_requirements' => [
            'min' => 'Ít nhất :count ký tự',
            'mixed_case' => 'Chữ hoa và chữ thường',
            'number' => 'Ít nhất 1 chữ số',
            'symbol' => 'Ít nhất 1 ký tự đặc biệt',
        ],
    ],

    'forgot_password' => [
        'title' => 'Quên mật khẩu',
        'description' => 'Nhập email để nhận liên kết đặt lại mật khẩu',
        'page_title' => 'Quên mật khẩu',
        'email' => 'Địa chỉ email',
        'submit' => 'Gửi liên kết đặt lại mật khẩu',
        'return_to' => 'Hoặc quay lại',
        'log_in' => 'đăng nhập',
    ],

    'reset_password' => [
        'title' => 'Đặt lại mật khẩu',
        'description' => 'Vui lòng nhập mật khẩu mới bên dưới',
        'page_title' => 'Đặt lại mật khẩu',
        'email' => 'Email',
        'password' => 'Mật khẩu',
        'confirm_password' => 'Xác nhận mật khẩu',
        'confirm_placeholder' => 'Xác nhận mật khẩu',
        'submit' => 'Đặt lại mật khẩu',
    ],

    'verify_email' => [
        'title' => 'Xác minh email',
        'description' => 'Vui lòng xác minh địa chỉ email bằng cách bấm vào liên kết chúng tôi vừa gửi cho bạn.',
        'page_title' => 'Xác minh email',
        'link_sent' => 'Liên kết xác minh mới đã được gửi tới địa chỉ email bạn dùng khi đăng ký.',
        'resend' => 'Gửi lại email xác minh',
        'log_out' => 'Đăng xuất',
    ],

    'accept_invite' => [
        'page_title' => 'Chấp nhận lời mời',
        'title' => 'Bạn đã được mời!',
        'description' => 'Bạn được mời tham gia không gian làm việc :workspace.',
        'workspace' => 'Không gian làm việc',
        'your_role' => 'Vai trò của bạn',
        'email' => 'Email',
        'accept' => 'Chấp nhận lời mời',
        'decline' => 'Từ chối lời mời',
        'login_prompt' => 'Đăng nhập hoặc tạo tài khoản để chấp nhận lời mời này.',
        'log_in' => 'Đăng nhập',
        'create_account' => 'Tạo tài khoản',
        'expired_title' => 'Lời mời này không còn hiệu lực',
        'expired_description' => 'Không gian làm việc của lời mời này đã bị xóa. Hãy yêu cầu chủ tài khoản gửi lời mời mới nếu bạn vẫn cần truy cập.',
        'expired_action' => 'Về trang chủ',
    ],

];
