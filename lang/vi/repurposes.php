<?php

declare(strict_types=1);

return [
    'title' => 'Tái sử dụng',
    'new' => 'Tái sử dụng mới',

    'flow' => [
        'no_source' => 'Chưa có tài khoản nguồn',
        'no_destinations' => 'Chưa có đích',
    ],

    'publish_mode' => [
        'title' => 'Đăng bài',

        'description' => 'Điều gì xảy ra khi có bài đăng mới.',
    ],

    'publish_modes' => [
        'publish' => 'Tự động đăng',

        'publish_hint' => 'Mỗi bài đăng mới được lên lịch ngay khi phát hiện.',

        'draft' => 'Tạo thành bản nháp',

        'draft_hint' => 'Mỗi bài đăng mới trở thành bản nháp ở đây để bạn xem lại và đăng.',
    ],

    'formats' => [
        'reel' => 'Reel',
        'video' => 'Video',
        'story' => 'Story',
    ],

    'source' => [
        'title' => 'Nguồn',
        'description' => 'FirstPost theo dõi tài khoản này để tìm bài đăng mới thuộc định dạng bên dưới.',
        'watch_label' => 'Theo dõi',
        'watch_description' => 'Loại bài đăng khởi tạo một lần đăng lại.',
        'needs_reconnect' => 'Cần kết nối lại',
    ],

    'summary' => [
        'sentence' => 'Mỗi :format mới bạn đăng trên :source đều được đăng lại tới :destinations.',
        'no_destinations' => 'Mỗi :format mới bạn đăng trên :source đang chờ một đích.',
        'no_source' => 'Lần tái sử dụng này chưa có tài khoản nguồn. Chọn một tài khoản để bắt đầu lại.',
    ],

    'empty' => [
        'title' => 'Chưa thiết lập tái sử dụng nào',
        'description' => 'FirstPost theo dõi tài khoản bạn chọn và đăng lại mọi bài đăng mới lên các mạng bạn chọn.',
    ],

    'table' => [
        'published' => 'Đã nhân bản',
        'last_polled' => 'Lần kiểm tra cuối',
    ],

    'status' => [
        'draft' => 'Bản nháp',
        'active' => 'Đang hoạt động',
        'paused' => 'Tạm dừng',
        'disabled' => 'Đã tắt',
    ],

    'create' => [
        'title' => 'Tái sử dụng mới',
        'description' => 'Chọn tài khoản FirstPost sẽ theo dõi. Bạn chọn đích ở màn hình tiếp theo.',
        'source_label' => 'Tài khoản nguồn',
        'source_placeholder' => 'Chọn một tài khoản',
        'source_search' => 'Tìm tài khoản',
        'source_empty' => 'Không tìm thấy tài khoản.',
        'source_placeholder' => 'Chọn một tài khoản',
        'no_accounts' => 'Hãy kết nối tài khoản Instagram hoặc Facebook trước. Chỉ các tài khoản này có thể làm nguồn, vì đây là những mạng duy nhất cho phép chúng tôi tải video xuống.',
        'submit' => 'Tạo',
        'connect' => 'Kết nối tài khoản',
    ],

    'show' => [
        'title' => 'Tái sử dụng',
        'saving' => 'Đang lưu...',
        'saved' => 'Đã lưu',
    ],

    'tabs' => [
        'configuration' => 'Cấu hình',
        'activity' => 'Hoạt động',
        'settings' => 'Cài đặt',
    ],

    'destinations' => [
        'title' => 'Đích',
        'description' => 'Chọn các tài khoản sẽ nhận bài. Mỗi tài khoản đăng theo định dạng bạn chọn.',
        'hint' => 'Chú thích chỉ được điều chỉnh theo từng mạng khi vượt quá giới hạn của mạng đó.',
        'none_available' => 'Chưa có tài khoản nào khác được kết nối trong không gian làm việc này.',
        'publish_as' => 'Đăng dưới dạng',
    ],

    'status_card' => [
        'title' => 'Trạng thái',
        'activate' => 'Kích hoạt',
        'pause' => 'Tạm dừng',
        'resume' => 'Tiếp tục',
        'disable' => 'Tắt',
        'watermark' => 'Theo dõi từ',
        'last_polled' => 'Lần kiểm tra cuối',
        'draft_hint' => 'Chọn ít nhất một đích, rồi kích hoạt. Chỉ những bài đăng sau khi bạn kích hoạt mới được nhân bản.',
        'active_hint' => 'FirstPost kiểm tra tài khoản này thường xuyên và nhân bản mọi bài đăng mới.',
        'paused_hint' => 'Việc kiểm tra đang tạm hoãn. Khi tiếp tục, quá trình sẽ tiếp diễn từ chỗ đã dừng, nên không mất bài nào đăng trong lúc đó.',
        'disabled_hint' => 'Đã tắt. Kích hoạt lại sẽ bắt đầu từ đầu: những bài bạn đã đăng trong lúc tắt sẽ không được nhân bản.',
    ],

    'items' => [
        'source' => 'Bản gốc',
        'published_at' => 'Đã đăng',
        'status' => 'Trạng thái',
        'detail' => 'Chi tiết',
        'posts' => 'Đã nhân bản tới',
        'view_original' => 'Xem bản gốc',
        'original_from' => 'bản gốc từ :date',
        'empty' => [
            'title' => 'Chưa có gì',
            'description' => 'Bài đăng của tài khoản này bên ngoài FirstPost sẽ hiện ở đây.',
        ],
        'open_post' => 'Mở bài đăng',
        'statuses' => [
            'pending' => 'Trong hàng đợi',
            'processing' => 'Đang xử lý',
            'published' => 'Đã nhân bản',
            'drafted' => 'Đã tạo bản nháp',
            'skipped' => 'Đã bỏ qua',
            'failed' => 'Thất bại',
        ],
        'reasons' => [
            'published_via_trypost' => 'Đã đăng qua FirstPost',
            'media_url_missing' => 'Mạng không cung cấp tệp có thể tải xuống, thường do âm thanh có bản quyền',
            'download_failed' => 'Không thể tải video xuống',
            'post_creation_failed' => 'Không thể tạo bài đăng',
            'no_usable_destinations' => 'Không có đích nào khả dụng để đăng',
        ],
    ],

    'menu' => [
        'label' => 'Thao tác khác',
    ],

    'danger' => [
        'title' => 'Xóa lần tái sử dụng này',
        'description' => 'Việc kiểm tra dừng ngay. Các bài đã tạo vẫn ở trong lịch của bạn.',
        'delete' => 'Xóa tái sử dụng',
    ],

    'health' => [
        'stopped_itself' => 'Đã tự dừng — mở ra để xem lý do',
        'source_missing' => 'Nhân bản đang tạm hoãn: lần tái sử dụng này chưa có tài khoản nguồn. Chọn một tài khoản rồi tiếp tục.',
        'source_unusable' => 'Nhân bản đang tạm hoãn: tài khoản mà lần tái sử dụng này theo dõi cần được kết nối lại.',
        'no_destinations' => 'Nhân bản đang tạm hoãn: không có đích nào khả dụng. Thêm một đích rồi tiếp tục.',
        'ready' => 'Vấn đề đã được khắc phục. Tiếp tục lần tái sử dụng này để nhân bản lại.',
    ],

    'errors' => [
        'source_already_used' => 'Tài khoản này đã cấp nguồn cho một lần tái sử dụng khác. Hãy sửa lần tái sử dụng đó thay vì tạo lần mới.',
        'source_missing' => 'Chọn tài khoản để theo dõi trước khi bắt đầu lần tái sử dụng này.',
        'source_unusable' => 'Kết nối lại tài khoản mà lần tái sử dụng này theo dõi trước khi bắt đầu.',
        'destinations_required' => 'Chọn ít nhất một đích trước khi kích hoạt.',
        'destination_needs_video' => 'Định dạng đó không hỗ trợ video.',
        'destination_not_supported' => 'Google Business không thể làm đích: bài đăng ở đó không nhận video.',
        'only_paused_resumes' => 'Chỉ lần tái sử dụng đang tạm dừng mới có thể tiếp tục.',
        'only_active_pauses' => 'Chỉ lần tái sử dụng đang hoạt động mới có thể tạm dừng.',
        'only_running_disables' => 'Chỉ lần tái sử dụng đang chạy mới có thể tắt.',
        'only_idle_activates' => 'Chỉ lần tái sử dụng ở bản nháp hoặc đã tắt mới có thể kích hoạt.',
        'destination_unavailable' => 'Tài khoản đích đó không còn khả dụng.',
        'destination_is_source' => 'Đích đó chính là tài khoản mà lần tái sử dụng này theo dõi.',
        'source_unavailable' => 'Tài khoản nguồn đó không còn khả dụng.',
        'action_failed' => 'Đã có lỗi xảy ra. Kiểm tra biểu mẫu và thử lại.',
    ],
];
