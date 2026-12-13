# Luồng cơ sở dữ liệu — FirstPost (TryPost)

Tài liệu đi kèm sơ đồ `database-schema.svg` / `database-schema.png`. Sơ đồ được dựng lại từ
`database/migrations` tại `origin/main` (`a04cbe7d`): 61 bảng, 90 khoá ngoại. Mọi khoá chính là
UUID, trừ các bảng hệ thống của Laravel (`jobs`, `failed_jobs`, `oauth_*`…).

Ảnh theo từng nhóm (thư mục `database-schema-parts/`, có cả `.svg` và `.png`; cột khoá ngoại trỏ
ra ngoài nhóm ghi `→ tên_bảng`):

| Mục | Ảnh |
| --- | --- |
| §1 Tài khoản, billing, users | `01-account-billing-users.png` |
| §1, §8 Workspace, nhãn, webhook, changelog | `02-workspace.png` |
| §2–3 Kênh và bài đăng | `03-channels-posts.png` |
| §4, §6 Ý tưởng, RSS, repurpose | `04-ideas-rss-repurpose.png` |
| §5 Kế hoạch nội dung tháng | `05-content-plan.png` |
| §7 Analytics | `06-analytics.png` |
| §8 OAuth (MCP) và bảng hệ thống | `07-oauth-system.png` |

Tài liệu mô tả **dữ liệu chảy qua các bảng thế nào**: ai tạo dòng nào, dòng nào sinh ra dòng nào,
và cột trạng thái nào đổi theo từng bước.

---

## 1. Xương sống: tài khoản → workspace → mọi thứ

```mermaid
erDiagram
    plans ||--o{ accounts : "plan_id"
    users ||--o{ accounts : "owner_id"
    accounts ||--o{ users : "account_id"
    accounts ||--o{ workspaces : "account_id"
    accounts ||--o{ subscriptions : "account_id"
    subscriptions ||--o{ subscription_items : ""
    accounts ||--o{ account_offer : ""
    offers ||--o{ account_offer : ""
    users ||--o{ user_workspace : ""
    workspaces ||--o{ user_workspace : ""
    accounts ||--o{ invites : ""
    workspaces ||--o{ social_accounts : ""
    workspaces ||--o{ posts : ""
```

- **`accounts`** là đơn vị tính tiền. Một account có một chủ (`owner_id` → `users`), một gói
  (`plan_id` → `plans`) và các bản ghi Stripe/Cashier (`subscriptions`, `subscription_items`).
  `plans.workspace_limit` quyết định account được tạo bao nhiêu workspace (`null` = không giới hạn).
- **`users`** thuộc một account (`account_id`) và đang đứng ở một workspace
  (`current_workspace_id`, liên kết logic, không có khoá ngoại).
- **`workspaces`** là ranh giới dữ liệu (tenant). Gần như mọi bảng nghiệp vụ đều có
  `workspace_id` và xoá theo cascade khi workspace bị xoá.
- **`user_workspace`** là bảng nối thành viên, mang hai cờ quyền `is_admin` và `requires_approval`
  (không còn role). **`invites`** giữ lời mời; cột `workspaces` (JSON) liệt kê các workspace sẽ
  được gắn khi người nhận chấp nhận.
- **Ưu đãi**: `?offer=<slug>` tạo một dòng `account_offer` (`claimed_at`). Webhook Stripe ghi
  `redeemed_at` khi subscription chuyển sang `active`/`trialing`.

### Luồng đăng ký → trả tiền

1. Đăng ký → `CreateUser` tạo `users` + `accounts` + workspace đầu tiên + `user_workspace`.
2. Link ưu đãi → `account_offer.claimed_at`.
3. Stripe Checkout → webhook tạo `subscriptions`/`subscription_items`, ghi `accounts.plan_id`,
   `account_offer.redeemed_at`. Trial không cần thẻ thì chỉ ghi `accounts.trial_ends_at`.

---

## 2. Kênh mạng xã hội (`social_accounts`)

```mermaid
flowchart LR
    OAuth[OAuth callback] -->|session, chưa ghi DB| Confirm[Trang xác nhận]
    Confirm -->|Finish connection| SA[(social_accounts)]
    SA -->|daily check| SA
    SA -->|disconnect| Del[Xoá mọi posts của kênh<br/>+ medias]
```

- Kết nối kênh **không ghi DB ở callback**: token nằm trong session (15 phút), chỉ khi người dùng
  bấm "Finish connection" mới tạo/cập nhật dòng `social_accounts`. Định danh duy nhất là
  `workspace_id + platform + platform_user_id`; kết nối lại cùng định danh thì cập nhật dòng cũ.
- Một dòng giữ token (`access_token`, `refresh_token`, `token_expires_at`), trạng thái
  (`status`, `disconnected_at`, `last_verified_at`), múi giờ kênh (`timezone`) và lịch đăng
  (`posting_schedule`, JSON), dùng cho hàng đợi.
- **Ngắt kết nối kênh sẽ xoá toàn bộ `posts` của kênh** (kèm `medias`). `analytics_publications`
  được giữ lại và chỉ bị gỡ liên kết.

---

## 3. Luồng bài đăng (`posts`) — trung tâm của hệ thống

Từ tháng 10/2026, mỗi bài đăng có **đúng một kênh**, lưu thẳng trên dòng `posts`
(`social_account_id`, `platform`, `content_type`, `meta`, ảnh chụp tên kênh, kết quả đăng). Bảng
`post_platforms` đã gộp vào `posts`. Các bài tạo cùng lúc cho nhiều kênh dùng chung `post_group_id`.

```mermaid
stateDiagram-v2
    [*] --> draft
    draft --> pending_approval: thành viên cần duyệt
    draft --> scheduled: lên lịch / vào hàng đợi
    pending_approval --> scheduled: ApprovePost
    pending_approval --> draft: RejectPost
    scheduled --> publishing: đến giờ (job)
    publishing --> published: FinalizePostPublication
    publishing --> failed
    failed --> scheduled: retry
    published --> [*]
```

Hai cột trạng thái chạy song song:

| Cột | Ý nghĩa | Ai ghi |
| --- | --- | --- |
| `posts.status` | vòng đời: draft, pending_approval, scheduled, publishing, published, failed | action của app; chỉ `FinalizePostPublication` chuyển sang published/failed |
| `posts.publish_status` | phía mạng xã hội: pending, publishing, retrying, pending_review, published, failed, rejected, deleted | các publisher qua `markPublication*()`, kèm `publication_updated_at` |

Các bảng xoay quanh một bài:

- **`medias`**: file đính kèm, đa hình qua `mediable_type`/`mediable_id`, đồng thời có các khoá
  ngoại trực tiếp `post_id`, `idea_id`, `rss_feed_item_id`, `workspace_id` (thư viện media).
- **`post_notes`**: ghi chú nội bộ trên bài, kèm `post_note_reactions` (emoji) và
  `post_note_mentions` (người được nhắc).
- **`post_workspace_label`**: gắn nhãn (`workspace_labels`, có `pillar_code`/`pillar_target` để
  đo tỷ lệ trụ cột nội dung).
- **`post_templates`**: mẫu nội dung, không liên kết với bài cụ thể.
- **Duyệt bài**: `approval_requested_by`, `approval_requested_at`, `approval_queue_position`,
  `approved_by`, `approved_at`; duyệt qua link email thì ghi `approved_by_email` +
  `approval_feedback`. Khi `workspaces.require_boss_approval` bật thì không bài nào được lên lịch
  hay đăng trước khi người duyệt đồng ý.
- **Hàng đợi**: `schedule_mode` (queue/custom) + `scheduled_at`; khe giờ lấy từ
  `social_accounts.posting_schedule`.
- **Lặp lại**: `recurrence_*`. Job `ScheduleNextOccurrence` tạo bài kế tiếp.
- **Thread**: `meta.thread_replies` lưu nội dung; `thread_reply_ids` + `error_context.thread_progress`
  ghi các phần đã lên mạng để retry không đăng trùng.

### Link theo dõi

Ngay trước khi đăng, `TrackLinksInContent` thay mỗi link trong caption bằng một short link:
một dòng **`tracked_links`** (`code`, `destination_url`, `post_id`, `social_account_id`). Mỗi lượt
bấm tạo một dòng **`tracked_link_clicks`** (`source`: facebook, messenger, instagram, zalo,
google, other_site, direct). Trang Performance tổng hợp từ đây.

### Webhook ra ngoài

Sự kiện của bài (`post.published`, `post.deleted_on_network`…) được gửi tới **`webhooks`** của
workspace; mỗi lần gửi ghi một dòng **`webhook_logs`** (mã phản hồi, số lần thử).

---

## 4. Ý tưởng → bài đăng (`ideas`)

```mermaid
flowchart LR
    Sheet[Google Sheet] -->|SyncContentPlanSource| CPS[(content_plan_sources)]
    CPS -->|1 dòng sheet = 1 idea| I[(ideas)]
    User[Người dùng] --> I
    I -->|GenerateContentPlanIdea<br/>AI viết caption + vẽ ảnh| I
    I -->|RequestIdeaApproval<br/>email người duyệt| I
    I -->|ApproveIdea| P[(posts)<br/>1 bài / kênh]
```

- **`ideas`** nằm trên bảng Kanban, cột là **`idea_stages`**; nhãn qua `idea_workspace_label`.
- Ý tưởng nhập từ kế hoạch nội dung giữ `content_plan_source_id` + `source_row_key` (khoá
  chống trùng khi đồng bộ lại), `source_brief`, `planned_publish_at`.
- `generation_status`: pending → generating → generated / failed (AI viết caption, vẽ ảnh vào
  `medias.idea_id`).
- `approval_status`: pending → approved / rejected, kèm `approval_channel_ids`,
  `approval_feedback`. Bị từ chối kèm góp ý thì sinh lại.
- **Được duyệt** → tạo một `posts` cho mỗi kênh đã chọn (chung `approval_post_group_id`), vào
  đúng giờ đã lên kế hoạch hoặc khe hàng đợi trống kế tiếp; idea chuyển sang cột Done.

---

## 5. Kế hoạch nội dung tháng (module `content_plan_*`)

Module riêng cho kế hoạch tháng theo thương hiệu, hiện đăng lên **Facebook Page**.

```mermaid
erDiagram
    brand_profiles ||--o{ content_plans : "1 kế hoạch / tháng"
    content_plans ||--o{ content_plan_weeks : ""
    content_plans ||--o{ content_plan_items : ""
    content_plan_weeks ||--o{ content_plan_items : ""
    content_plan_items ||--o{ content_plan_captions : "các phiên bản caption"
    content_plan_items ||--o{ content_plan_images : ""
    content_plans ||--o{ content_plan_images : ""
    content_plans ||--o{ content_plan_reviews : "vòng duyệt"
```

1. **`brand_profiles`**: hồ sơ thương hiệu (mô tả, dịch vụ, khách hàng, `pillars`, giọng văn,
   điều cấm, hashtag, `default_schedule`, `approver_email`, kênh `social_account_id`).
2. **`content_plans`**: một dòng cho mỗi (thương hiệu, tháng), duy nhất theo
   `brand_profile_id + month`; `ai_status` theo dõi lúc AI dựng bảng.
3. **`content_plan_weeks`** / **`content_plan_items`**: từng bài trong tháng (`code` duy nhất trong
   kế hoạch, `publish_at`, `pillar`, góc nhìn, hook, chữ trên ảnh, CTA…).
4. **`content_plan_captions`**: các phiên bản caption (AI hoặc người viết, `version`).
   **`content_plan_images`**: ảnh tải lên, ghép vào bài qua `content_plan_item_id`
   (`null` = chưa khớp bài nào).
5. **`content_plan_reviews`**: mỗi lần gửi cho sếp duyệt là một vòng (`round`), có hạn
   (`expires_at`); `items` là ảnh chụp lúc gửi, `results` là câu trả lời. Kết quả ghi lại vào
   `content_plan_items.boss_approved` / `boss_feedback`.
6. **Đăng**: lệnh `PublishDueContentPlanItemsCommand` nhận các item đến hạn, đánh dấu
   `publishing_at` để hai lần chạy không đăng trùng, rồi gọi `PublishToFacebookPage`. Thành công
   thì ghi `post_url`, `published_at`; thất bại thì tăng `publish_attempts`, đặt
   `next_attempt_at`, ghi `publish_error`. Hết lượt thử thì chuyển `failed` và email người lên lịch
   (`scheduled_by`).

Trạng thái `content_plan_items.status`:

```
ai_draft → planned → pending_review → (needs_changes ↺) → approved
         → written → has_media → scheduled → published / failed
```

Lưu ý: luồng này **đăng thẳng lên Facebook từ `content_plan_items`**, không đi qua bảng `posts`.
Cột `post_group_id` trên item dùng để nối với bài trong `posts` khi có.

---

## 6. Nguồn nội dung tự động: RSS và Repurpose

**RSS**: `rss_feed_collections` → `rss_feeds` (`url_hash`, lịch fetch `next_fetch_at`, đếm lỗi)
→ `rss_feed_items`. Media của một item lưu vào `medias.rss_feed_item_id`.

**Repurpose** (tự đăng lại nội dung từ một kênh nguồn sang các kênh khác):

```mermaid
flowchart LR
    Src[social_accounts nguồn] -->|poll| R[(repurposes)]
    R -->|mỗi bài nguồn mới| RI[(repurpose_items)]
    RI -->|ProcessRepurposeItem| P[(posts)<br/>repurpose_item_id]
```

- `repurposes.status`: draft, active, paused, disabled. `paused_reason = null` nghĩa là người
  dùng tự tạm dừng; có giá trị nghĩa là hệ thống dừng (ví dụ kênh nguồn mất kết nối) và được tự
  chạy lại khi kênh hồi phục.
- `repurpose_items.status`: pending → processing → published / drafted / skipped / failed. Mỗi
  item sinh ra các `posts` (cột `posts.repurpose_item_id`).

---

## 7. Analytics

```mermaid
flowchart LR
    SA[(social_accounts)] --> SS[(analytics_sync_states)]
    SA --> AD[(analytics_account_daily_snapshots)]
    SA --> PI[(analytics_page_daily_insights)]
    SA --> AP[(analytics_publications)]
    P[(posts)] -.post_id.-> AP
    AP --> APD[(analytics_publication_daily_snapshots)]
```

- **`analytics_sync_states`**: con trỏ đồng bộ theo kênh và loại dữ liệu (`checkpoint`,
  `high_watermark_at`, lỗi gần nhất).
- **`analytics_publications`**: một dòng cho mỗi bài trên mạng (do TryPost đăng hoặc tìm thấy
  khi quét), nối về `posts.post_id` khi bài là của TryPost. Chứa số liệu mới nhất,
  `provider_metadata` (ví dụ kết quả poll X), `availability`.
- **`analytics_publication_daily_snapshots`**: số liệu theo ngày của từng bài.
- **`analytics_account_daily_snapshots`**: follower và chỉ số cấp tài khoản theo ngày.
  **`analytics_page_daily_insights`**: insight trang theo ngày (`metrics` JSON), duy nhất theo
  `social_account_id + date`.
- Khi collector xác nhận bài đã bị xoá trên mạng: `posts.publish_status = deleted`,
  `posts.status` vẫn là published.

---

## 8. Các nhóm phụ

| Nhóm | Bảng | Vai trò |
| --- | --- | --- |
| Workspace | `workspace_labels`, `workspace_signatures` | nhãn/trụ cột nội dung; chữ ký chèn cuối bài |
| Thông báo | `notification_preferences` | bật/tắt từng loại email cho từng user |
| Nguồn media | `media_source_connections` | token Canva/Google Drive của user |
| Changelog | `changelog_entries`, `changelog_entry_views` | mục "What's New"; view = user đã mở, kèm `reaction` |
| OAuth / MCP | `oauth_clients`, `oauth_auth_codes`, `oauth_access_tokens`, `oauth_refresh_tokens`, `oauth_device_codes` | Passport cho AI client (ChatGPT, Claude); token gắn `workspace_id` |
| Hệ thống | `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `sessions`, `password_reset_tokens` | hạ tầng Laravel |

---

## 9. Quy tắc xoá (cascade) cần nhớ

- Xoá **workspace** → cascade gần như mọi bảng nghiệp vụ có `workspace_id`.
- Ngắt **kênh** → app xoá `posts` của kênh; `analytics_publications` chỉ bị gỡ liên kết.
- Xoá **user** → các cột "ai làm" (`approved_by`, `sent_by`, `scheduled_by`, `user_id` trên
  ideas/posts…) phần lớn là `nullOnDelete`, dữ liệu vẫn còn.
- Xoá **content_plan** → cascade weeks, items, reviews, images; xoá item → cascade captions.
- Xoá **post** → cascade notes, labels; `tracked_links.post_id` thành null (link vẫn chạy).
