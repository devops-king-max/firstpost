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

    'or_continue_with' => 'Hoặc tiếp tục với',
    'or_continue_with_email' => 'Hoặc tiếp tục với email',
    'google_login' => 'Đăng nhập bằng Google',
    'google_signup' => 'Đăng ký bằng Google',
    'github_login' => 'Đăng nhập bằng GitHub',
    'social_no_account' => 'Chưa có tài khoản nào dùng email :provider này. Hãy nhờ quản trị workspace tạo tài khoản cho bạn.',
    'google_email_not_verified' => 'Google chưa xác minh địa chỉ email này nên chúng tôi không thể đăng nhập bằng email đó.',
    'github_signup' => 'Đăng ký bằng GitHub',
    'github_email_unavailable' => 'Không thể lấy email của bạn từ GitHub. Hãy để email GitHub ở chế độ công khai hoặc cấp quyền email, rồi thử lại.',

    'showcase' => [
        'title' => 'Lên kế hoạch, đăng bài và phát triển mọi kênh ở một nơi',
        'description' => 'Lên lịch bài cho tất cả kênh mạng xã hội, cùng làm với đội của bạn và xem bài nào mang lại kết quả.',
        'points' => [
            'schedule' => 'Lên lịch cả tuần bài đăng chỉ trong vài phút',
            'collaborate' => 'Cùng đội duyệt và phê duyệt bài viết',
            'insights' => 'Xem bài nào mang lại kết quả',
        ],
    ],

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

    'change_password' => [
        'page_title' => 'Đặt mật khẩu của bạn',
        'title' => 'Đặt mật khẩu riêng của bạn',
        'description' => 'Bạn đã đăng nhập bằng mật khẩu do quản trị viên cấp. Hãy đặt mật khẩu riêng để tiếp tục.',
        'email' => 'Email',
        'password' => 'Mật khẩu mới',
        'confirm_password' => 'Nhập lại mật khẩu mới',
        'submit' => 'Lưu mật khẩu',
        'sign_out' => 'Đăng xuất',
        'same_as_temporary' => 'Hãy chọn mật khẩu khác với mật khẩu được cấp.',
        'required' => 'Hãy đặt mật khẩu riêng trước khi tiếp tục.',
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
