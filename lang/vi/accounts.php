<?php

declare(strict_types=1);

return [
    'bluesky' => [
        'title' => 'Kết nối Bluesky',
        'description' => 'Nhập thông tin đăng nhập của bạn để kết nối',
        'email' => 'Tên người dùng hoặc email',
        'email_placeholder' => 'tenban.bsky.social',
        'app_password' => 'Mật khẩu ứng dụng',
        'app_password_placeholder' => 'xxxx-xxxx-xxxx-xxxx',
        'app_password_hint' => 'Hãy dùng <strong>Mật khẩu ứng dụng</strong> để bảo mật. Tạo mật khẩu tại <a href="https://bsky.app/settings/app-passwords" target="_blank" class="underline">bsky.app/settings</a>.',
        'submit' => 'Kết nối Bluesky',
        'submitting' => 'Đang kết nối...',
        'invalid_credentials' => 'Thông tin đăng nhập không hợp lệ.',
        'connection_error' => 'Lỗi khi kết nối Bluesky. Vui lòng thử lại.',
    ],

    'mastodon' => [
        'title' => 'Kết nối Mastodon',
        'description' => 'Nhập máy chủ Mastodon của bạn',
        'instance_url' => 'URL máy chủ',
        'instance_placeholder' => 'https://mastodon.social',
        'instance_hint' => 'Ví dụ: mastodon.social hoặc techhub.social.',
        'submit' => 'Tiếp tục với Mastodon',
        'submitting' => 'Đang kết nối...',
        'instance_unreachable' => 'Không thể kết nối tới máy chủ Mastodon này.',
        'connection_error' => 'Lỗi khi kết nối tới máy chủ Mastodon.',
    ],

    'telegram' => [
        'title' => 'Kết nối Telegram',
        'description' => 'Liên kết kênh hoặc nhóm',
        'steps' => 'Các bước',
        'step_admin' => 'Thêm :bot làm quản trị viên của kênh hoặc nhóm Telegram của bạn.',
        'open_bot' => 'Mở trong Telegram',
        'step_command' => 'Gửi lệnh này trong kênh hoặc nhóm:',
        'waiting' => 'Đang chờ kết nối kênh…',
        'copy_command' => 'Sao chép lệnh',
        'expired' => 'Lệnh này đã hết hạn. Tạo lệnh mới để thử lại.',
        'new_command' => 'Tạo lệnh mới',
        'error_generic' => 'Không thể bắt đầu kết nối. Vui lòng thử lại.',
        'network_taken' => 'Không gian làm việc này đã kết nối một kênh Telegram. Hãy ngắt kết nối kênh đó trước.',
        'wrong_chat' => 'Hãy gửi lệnh trong kênh bạn đang kết nối lại.',
        'busy' => 'Một kết nối khác vẫn đang hoàn tất. Hãy gửi lại lệnh sau giây lát.',
        'help' => [
            'channel_admins' => 'Thêm quản trị viên vào kênh',
            'group_admins' => 'Thêm quản trị viên vào nhóm',
            'bot_privacy' => 'Bot có thể đọc gì trong nhóm',
        ],
    ],

    'instagram_connect' => [
        'title' => 'Bạn muốn kết nối tài khoản Instagram của mình theo cách nào?',
        'description' => 'Các tính năng phụ thuộc vào loại tài khoản Instagram của bạn và cách kết nối bạn chọn.',
        'professional_title' => 'Chuyên nghiệp',
        'professional_types' => '(Doanh nghiệp và Nhà sáng tạo)',
        'facebook_types' => '(liên kết với một Trang Facebook)',
        'badge' => 'Đăng tự động',
        'features' => [
            'automatic' => [
                'title' => 'Đăng tự động',
                'description' => 'Bạn lên lịch, chúng tôi sẽ đăng',
            ],
            'metrics' => [
                'title' => 'Số liệu bài đã đăng',
                'description' => 'Xem hiệu suất các bài đã đăng',
            ],
            'music' => [
                'title' => 'Nhạc cho Reels',
                'description' => 'Thêm bản nhạc từ thư viện của Instagram',
            ],
        ],
        'connect' => 'Kết nối với Instagram',
        'convert_hint' => 'Instagram sẽ nhắc bạn chuyển sang tài khoản chuyên nghiệp nếu cần.',
        'help' => [
            'account_type' => 'Tìm loại tài khoản Instagram của bạn',
            'convert' => 'Chuyển tài khoản Instagram sang tài khoản chuyên nghiệp',
        ],
    ],

    'instagram_facebook_requirements' => [
        'title' => 'Kết nối Instagram qua Facebook',
        'subtitle' => 'Dưới đây là những điều bạn cần biết 👇',
        'heading' => 'Yêu cầu',
        'items' => [
            'account_type' => [
                'lead' => 'Tài khoản Instagram Doanh nghiệp hoặc Nhà sáng tạo,',
                'rest' => 'không phải hồ sơ Instagram cá nhân.',
            ],
            'page' => [
                'lead' => 'Được liên kết với một Trang Facebook,',
                'rest' => 'không phải hồ sơ Facebook. Cần liên kết Instagram với Facebook trên Meta?',
            ],
            'admin' => [
                'lead' => 'Đăng nhập với tư cách quản trị viên Trang Facebook',
                'rest' => 'với “toàn quyền kiểm soát”.',
            ],
            'permissions' => [
                'lead' => 'Chọn tất cả quyền cho mọi Trang và tài khoản Instagram',
                'rest' => 'khi kết nối, kể cả những tài khoản bạn không kết nối với FirstPost.',
            ],
        ],
        'learn_how' => 'Tìm hiểu cách làm.',
        'note' => 'Kết nối sẽ không hoạt động nếu thiếu bất kỳ yêu cầu nào ở trên.',
        'connect' => 'Kết nối qua Facebook',
    ],

    'flash' => [
        'disconnected_paused_repurposes' => 'Đã ngắt kết nối tài khoản. :count quy trình tự động đã tạm dừng.|Đã ngắt kết nối tài khoản. :count quy trình tự động đã tạm dừng.',
        'disconnected' => 'Đã ngắt kết nối tài khoản!',
        'session_expired' => 'Phiên đã hết hạn. Vui lòng thử lại.',
        'workspace_not_found' => 'Không tìm thấy không gian làm việc.',
        'already_connected' => 'Nền tảng này đã được kết nối.',
        'no_youtube_channels' => 'Không tìm thấy kênh YouTube nào. Vui lòng tạo kênh trước.',
    ],

    'connect' => [
        'label' => 'Kết nối kênh',
        'close' => 'Đóng',
        'title_single' => 'Kết nối tài khoản của bạn',
        'title_select' => 'Chọn tài khoản',
        'subtitle_single' => 'Chọn tài khoản mà FirstPost sẽ đăng lên trên :network.',
        'subtitle_select' => 'Chọn các tài khoản mà FirstPost sẽ đăng lên trên :network.',
        'selected' => ':count đã chọn',
        'select_all' => 'Chọn tất cả',
        'connected' => 'Đã kết nối',
        'all_connected' => 'Tất cả tài khoản :network của bạn đã được kết nối.',
        'finish' => 'Hoàn tất kết nối',
        'switch' => [
            'button' => 'Đổi tài khoản',
            'button_short' => 'Đổi',
            'title' => 'Kết nối tài khoản khác',
            'description' => 'Truy cập :site và chuyển sang tài khoản bạn muốn, sau đó bấm “Kết nối với :network” bên dưới.',
            'connect' => 'Kết nối với :network',
        ],
        'types' => [
            'profile' => 'Hồ sơ',
            'page' => 'Trang',
            'channel' => 'Kênh',
            'location' => 'Vị trí',
            'server' => 'Máy chủ',
        ],
        'help' => [
            'label' => 'Cần trợ giúp',
            'missing' => 'Thiếu tài khoản? Kiểm tra xem bạn có quyền quản lý tài khoản đó, rồi thử lại và cấp mọi quyền.',
        ],
        'states' => [
            'cancelled' => [
                'title' => 'Đã hủy kết nối',
                'description' => 'Không có tài khoản nào được kết nối. Bạn có thể thử lại khi sẵn sàng.',
            ],
            'missing_permission' => [
                'title' => 'Cần cấp quyền',
                'description' => 'FirstPost cần quyền đăng bài của bạn. Hãy kết nối lại và giữ quyền đó được chọn.',
            ],
            'expired' => [
                'title' => 'Kết nối này đã hết hạn',
                'description' => 'Để bảo mật, kết nối hết hạn sau 15 phút. Hãy bắt đầu lại để kết nối tài khoản.',
            ],
            'error' => [
                'title' => 'Không thể kết nối',
            ],
        ],
        'actions' => [
            'try_again' => 'Thử lại',
            'back' => 'Quay lại',
            'connect_again' => 'Kết nối lại',
            'start_again' => 'Bắt đầu lại',
        ],
        'errors' => [
            'bluesky_email_unconfirmed' => 'Xác minh email trong cài đặt Bluesky, rồi kết nối lại tài khoản. FirstPost yêu cầu email đã xác minh để đăng video.',
            'error_connecting' => 'Lỗi khi kết nối tài khoản. Vui lòng thử lại.',
            'network_taken' => 'Không gian làm việc này đã có tài khoản cho mạng xã hội này. Hãy ngắt kết nối tài khoản đó trước.',
            'wrong_account' => 'Đó là tài khoản khác. Hãy ủy quyền cho tài khoản bạn đang kết nối lại.',
            'all_connected' => 'Mọi tài khoản trên lần đăng nhập này đều đã được kết nối.',
            'identity_connected' => 'Tài khoản này đã được kết nối.',
            'busy' => 'Một kết nối khác vẫn đang hoàn tất. Vui lòng thử lại sau giây lát.',
            'session_expired' => 'Phiên đã hết hạn. Vui lòng thử lại.',
            'workspace_not_found' => 'Không tìm thấy không gian làm việc.',
            'invalid_state' => 'Trạng thái không hợp lệ. Vui lòng thử lại.',
            'failed_to_authenticate' => 'Không thể xác thực.',
            'failed_to_get_profile' => 'Không thể lấy hồ sơ.',
            'page_not_found' => 'Không tìm thấy Trang.',
            'channel_not_found' => 'Không tìm thấy kênh.',
            'pages_read_incomplete' => 'Chúng tôi chưa đọc xong các Trang của bạn. Vui lòng thử lại sau giây lát.',
            'publish_permission_missing' => 'FirstPost cần quyền đăng bài của bạn. Hãy kết nối lại và giữ quyền đó được chọn.',
            'cancelled' => 'Đã hủy kết nối.',
            'pages_missing_permission' => 'Đã tìm thấy các Trang nhưng không có Trang nào bạn có thể đăng lên. Bạn cần có vai trò trên chính Trang đó và chấp nhận mọi quyền.',
            'no_facebook_pages' => 'Không tìm thấy Trang Facebook nào. Bạn cần là quản trị viên của ít nhất một Trang.',
            'no_facebook_instagram_pages' => 'Không tìm thấy Trang Facebook nào có liên kết tài khoản Instagram.',
            'no_youtube_channels' => 'Không tìm thấy kênh YouTube nào. Vui lòng tạo kênh trước.',
            'not_linkedin_admin' => 'Bạn không phải quản trị viên của trang LinkedIn nào.',
            'no_google_business_locations' => 'Không tìm thấy địa điểm Google Business Profile nào. Hãy xác minh doanh nghiệp của bạn trước.',
            'location_not_found' => 'Không tìm thấy địa điểm.',
        ],
    ],
];
