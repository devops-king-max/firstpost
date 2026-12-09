# Ý tưởng content — hướng dẫn sử dụng và cài đặt

Module **Ý tưởng content** giúp team làm content theo tháng cho từng fanpage, từ lúc lên ý tưởng đến khi bài được đăng lên Facebook:

```
AI lên ý tưởng → Sửa → Sếp duyệt qua email → Sửa lại và gửi lại → AI viết nội dung
→ Gắn ảnh thiết kế → Lên lịch → Tự đăng lên Facebook (điền link bài)
```

Mở từ thanh bên: **Ý tưởng content** (`/content-plans`). Giao diện tiếng Việt, ngày giờ dạng `dd/mm/yyyy`, múi giờ mặc định Việt Nam (`Asia/Ho_Chi_Minh`).

## 1. Trạng thái của một bài

| Trạng thái | Ý nghĩa |
| --- | --- |
| Nháp AI | AI mới đề xuất, chờ team xem |
| Kế hoạch | Team đã nhận ý tưởng |
| Chờ duyệt | Đã gửi sếp, chờ trả lời |
| Cần sửa | Sếp góp ý, cần sửa |
| Đã duyệt | Sếp đã duyệt |
| Đã có nội dung | Đã có caption và hashtag |
| Đã có ảnh | Có cả nội dung và ảnh, sẵn sàng lên lịch |
| Đã lên lịch | Sẽ tự đăng đúng giờ |
| Đã đăng | Đã đăng, có link bài |
| Lỗi đăng | Thử đăng 3 lần không được |

Luồng: Nháp AI → Kế hoạch → Chờ duyệt → Cần sửa ⇄ Chờ duyệt → Đã duyệt → Đã có nội dung → Đã có ảnh → Đã lên lịch → Đã đăng (hoặc Lỗi đăng).
Trạng thái "Đã có nội dung" và "Đã có ảnh" tự cập nhật theo việc bài có caption và có ảnh hay chưa.

## 2. Chuẩn bị (làm một lần cho mỗi fanpage)

1. Vào **Hồ sơ thương hiệu** (nút trên đầu trang) và điền: mô tả, dịch vụ, đối tượng, giọng văn, điều cấm, hotline, hashtag riêng, các trụ cột nội dung, lịch đăng mặc định.
2. Điền **email người duyệt** (sếp). Link duyệt sẽ gửi tới email này.
3. Chọn **trang Facebook** của thương hiệu. Trang phải được kết nối ở mục Kênh và có quyền đăng bài (`pages_manage_posts`).
4. (Tuỳ chọn) dán link Google Sheet kế hoạch để nhập bài từ sheet.

Có nhiều fanpage thì chọn thương hiệu ở ô chọn trên đầu trang: ô hiện vài trang mở gần đây, gõ tên (không cần dấu) để tìm trang khác.

## 3. Quy trình hằng tháng

### Bước 1 — AI lên ý tưởng
Nút **AI lên ý tưởng**: AI đọc hồ sơ thương hiệu, lịch đăng và các bài gần đây, rồi đề xuất ý tưởng cho mỗi khung giờ còn trống. Bài mới ở trạng thái *Nháp AI*; bài có sẵn giữ nguyên. Có thể nhắn thêm gợi ý (ví dụ: "tháng này đẩy gói Tết"). Chọn **Chuyển hết thành Kế hoạch** hoặc xoá các bài nháp.

### Bước 2 — Sửa
Bấm vào một bài để mở ngăn bên và sửa từng trường (tiêu đề/hook, angle, chữ trên ảnh, ý chính caption, CTA…). Có hai kiểu xem: **Bảng** (như Google Sheet, kéo để đổi thứ tự) và **Thẻ**. Có thể nhập từ Google Sheet hoặc CSV và xuất CSV/Excel.

### Bước 3 — Sếp duyệt qua email
Nút **Gửi tới <email sếp>** gửi các bài chưa duyệt (không gồm Nháp AI). Sếp mở link trong email (không cần đăng nhập), tích *Duyệt* hoặc ghi góp ý cho từng bài rồi bấm **Gửi kết quả**. Link có hiệu lực 14 ngày (`CONTENT_PLAN_REVIEW_DAYS`) và mỗi vòng chỉ trả lời được một lần. Người gửi nhận email tóm tắt kết quả.

### Bước 4 — Sửa lại và gửi lại
Bài sếp chưa duyệt chuyển *Cần sửa*, hiện góp ý của sếp. Có thể bấm **AI sửa theo góp ý** (AI chỉ đề xuất, bạn xem rồi bấm Lưu mới áp dụng). Gửi lại thì chỉ gửi các bài còn chưa duyệt, thành vòng mới. **Lịch sử duyệt** ghi lại từng vòng.

### Bước 5 — AI viết nội dung
Chỉ bài đã duyệt mới viết được.
- **Từng bài:** trong ngăn bên, mục *Nội dung bài đăng*, bấm **AI viết caption**. Caption mở đầu bằng đúng tiêu đề đã duyệt, theo giọng văn và hotline trong hồ sơ, kèm 3–8 hashtag. Ô *Hướng dẫn thêm cho AI* để nhắn "ngắn hơn", "nhấn vào quà tặng"… **AI viết lại** cho bản khác.
- **Cả tháng:** nút **AI viết nội dung** (kèm số bài còn thiếu) viết dần cho mọi bài đã duyệt chưa có nội dung, chạy nền; bài nào lỗi sẽ được liệt kê.
- Sửa tay rồi bấm **Lưu nội dung**. Mỗi lần AI viết hay bạn sửa đều lưu thành một phiên bản; mục *Các phiên bản* có nút **Dùng bản này** để quay lại bản cũ.
- AI không được bịa số liệu: chỗ cần xác nhận được đánh dấu `[cần xác nhận: …]`. Hãy đọc lại trước khi đăng.

### Bước 6 — Gắn ảnh thiết kế
- **Từng bài:** trong ngăn bên, mục *Ảnh thiết kế*: kéo thả nhiều ảnh hoặc bấm *chọn ảnh*; kéo ảnh (hoặc dùng nút ‹ ›) để đổi thứ tự đăng; ảnh đầu tiên là ảnh đầu bài.
- **Cả thư mục:** nút **Tải thư mục ảnh**, chọn hoặc kéo thả thư mục tháng, ví dụ:
  ```
  Tháng 12/
    P01/ 1.png 2.png
    P02/ banner.jpg
    P03_cover.png        (tên file bắt đầu bằng mã bài cũng được)
  ```
  Hệ thống tự ghép theo mã bài (`P01`, `p1`, `P01 - Noel` đều hiểu là P01). Trước khi tải có bước xem trước. Ảnh không khớp bài nào nằm ở mục **Ảnh chưa gắn vào bài**, nơi bạn chọn bài để gắn hoặc xoá.
- Giới hạn: JPG, PNG, WebP, GIF; tối đa 10 MB/ảnh (giới hạn của Facebook); tối đa 30 ảnh/bài. File không phải ảnh bị bỏ qua.
- Ảnh lưu trên kho file của app (S3 thì ở thư mục `medias/content-plans/`, phải là thư mục bucket cho xem công khai vì Facebook tải ảnh từ link).

### Bước 7 — Lên lịch và tự đăng
- **Lên lịch đăng** (từng bài) hoặc **Lên lịch cả tháng**. Chỉ bài **đã duyệt, có nội dung và có ảnh**, còn ngày giờ đăng ở tương lai và thương hiệu đã nối trang Facebook mới lên lịch được; nếu thiếu, ngăn bên liệt kê còn thiếu gì. **Huỷ lịch** để đưa bài ra khỏi lịch.
- Mỗi phút lệnh `content-plans:publish-due` đăng các bài đến giờ qua Graph API: một ảnh thì đăng dạng ảnh, nhiều ảnh thì một bài đính kèm đủ ảnh theo thứ tự. Nội dung là caption, xuống dòng rồi hashtag.
- Đăng xong: bài thành *Đã đăng*, **link bài được điền** vào cột *Link bài đăng*.
- **Lỗi và thử lại:** đăng lỗi thì thử lại sau 5 phút rồi sau 15 phút (tối đa 3 lần). Hết 3 lần bài thành *Lỗi đăng* kèm lý do và người đã lên lịch nhận email. Lỗi mà thử lại cũng vô ích (token hết hạn, thiếu quyền, trang bị ngắt kết nối) thì báo lỗi ngay. Bấm **Đăng lại** sau khi đã khắc phục.
- Bài đã đăng không đổi ảnh được nữa.

## 4. Cài đặt

### Biến môi trường (`.env`)

| Biến | Ý nghĩa |
| --- | --- |
| `CONTENT_PLAN_DRY_RUN` | `true` = **chạy thử**: email chỉ ghi vào log, **không đăng gì lên Facebook** (bài chỉ được ghi nhận là đã đăng với link có chữ `dry-run`). Mặc định `false`. Khi bật, trang hiện thanh cảnh báo vàng. |
| `CONTENT_PLAN_REVIEW_DAYS` | Số ngày link duyệt của sếp có hiệu lực (mặc định 14). |
| `ANTHROPIC_API_KEY` | Khoá Claude để AI lên ý tưởng, viết caption. Dán vào `.env`, không đưa lên git. |
| `AI_CONTENT_IDEAS_PROVIDER`, `AI_CONTENT_IDEAS_MODEL` | Đổi nhà cung cấp/mô hình AI (mặc định Claude). Không có khoá thì dùng `AI_TEXT_PROVIDER`. |
| `MAIL_*` | Gửi email thật (duyệt, kết quả duyệt, lỗi đăng). Dùng Gmail thì `MAIL_PASSWORD` phải là **App Password**, không phải mật khẩu đăng nhập. |
| `FILESYSTEM_DISK`, `AWS_*` | Nơi lưu ảnh. Với S3, bucket phải cho xem công khai thư mục `medias/`. |

Mọi bí mật chỉ nằm trong `.env`, không commit.

### Tiến trình cần chạy
- **Horizon** (hàng đợi): gửi email, AI viết cả tháng, đăng bài. Sau khi cập nhật code phải chạy `php artisan horizon:terminate` để worker nạp code mới.
- **Scheduler** (`php artisan schedule:work` hoặc cron `schedule:run` mỗi phút): chạy `content-plans:publish-due` mỗi phút, `content-plans:remind` (nhắc lên ý tưởng tháng sau, ngày 1 hằng tháng lúc 8h) và đồng bộ sheet mỗi giờ.

### Lệnh hữu ích
```bash
php artisan db:seed --class=ContentPlanDemoSeeder   # dữ liệu mẫu: First Post và Luxe Hotel (kế hoạch 12 tuần)
php artisan content-plans:publish-due               # đăng ngay các bài đã đến giờ
php artisan content-plans:remind --month=2027-01    # nhắc lên ý tưởng cho một tháng
```

### Docker (môi trường dev của dự án)
Container không gắn thư mục code: sau khi sửa code phải chép vào container (`docker compose cp <thư mục> app:/var/www/html/`), chạy `php artisan migrate --force` nếu có migration, rồi `php artisan horizon:terminate`. Docker tắt giữa chừng thì bật lại bằng `docker compose start` (đừng `up -d` kẻo tạo lại container và mất code đã chép).

## 5. Chạy thử trước khi đăng thật
1. Đặt `CONTENT_PLAN_DRY_RUN=true`, chạy `php artisan config:clear` và `php artisan horizon:terminate`.
2. Chạy cả quy trình trên một thương hiệu thử. Email được ghi vào log (`storage/logs`), bài đến giờ chỉ được đánh dấu đã đăng.
3. Khi đúng ý: đặt `CONTENT_PLAN_DRY_RUN=false` (hoặc xoá dòng đó), xoá cache cấu hình, khởi động lại Horizon.
4. Lần đầu đăng thật nên chọn **một bài thử**, đặt giờ gần và kiểm tra bài trên trang Facebook.

## 6. Xử lý sự cố

| Hiện tượng | Cách xử lý |
| --- | --- |
| Email không tới, log báo lỗi 535 | Gmail từ chối: tạo App Password và điền `MAIL_PASSWORD`. Job lỗi nằm trong `failed_jobs`; chỉ chạy lại đúng job cần bằng `php artisan queue:retry <id>`, **đừng** `queue:retry all` (sẽ gửi lại cả email cũ). |
| Email/AI chạy code cũ sau khi cập nhật | Chạy `php artisan horizon:terminate`. |
| Ảnh hiện icon lỗi | Bucket chưa cho xem công khai thư mục `medias/`, hoặc `APP_URL`/`AWS_URL` sai. |
| Bài báo "Lỗi đăng": token / quyền | Kết nối lại trang Facebook ở mục Kênh rồi bấm **Đăng lại**. |
| Nút Lên lịch bị mờ | Mở ngăn bên của bài, đọc mục "Còn thiếu để lên lịch". |
| AI báo lỗi hoặc không phản hồi | Kiểm tra `ANTHROPIC_API_KEY` (hoặc nhà cung cấp đã chọn); bấm thử lại. |

## 7. Giới hạn hiện tại
- Bài của module này chạy theo lịch riêng nên **không hiện** trên trang *Lịch* và *Xuất bản* của TryPost.
- Chỉ đăng bài có ảnh (một hoặc nhiều ảnh); chưa hỗ trợ video hay bài chỉ có chữ.
- Chưa đăng lại bài đã đăng; sửa bài sau khi đăng phải làm trực tiếp trên Facebook.

## 8. Kiểm thử
```bash
php artisan test tests/Feature/ContentPlan tests/Feature/LocalizationParityTest.php tests/Feature/Media/AuditMediaTest.php
```
Các bộ test của module (`tests/Feature/ContentPlan/`):

| File | Kiểm tra |
| --- | --- |
| `ContentPlanModuleTest` | bảng kế hoạch, nhập/xuất, sắp xếp, sửa từng ô |
| `ContentPlanAiIdeasTest` | AI lên ý tưởng (AI được giả lập, không gọi thật) |
| `ContentPlanReviewTest` | gửi duyệt, trang duyệt của sếp, vòng duyệt, hết hạn, AI sửa theo góp ý |
| `ContentPlanCaptionTest` | AI viết caption, phiên bản, viết cả tháng, bài chưa duyệt bị từ chối |
| `ContentPlanImageTest` | tải ảnh, ghép thư mục P01/P02, ảnh chưa gắn, sắp xếp, xoá |
| `ContentPlanPublishTest` | điều kiện lên lịch, đăng qua Graph API (giả lập), thử lại 3 lần, email lỗi, chạy thử |

Mọi lời gọi AI và Facebook trong test đều được giả lập, nên chạy test không gửi gì ra ngoài.
