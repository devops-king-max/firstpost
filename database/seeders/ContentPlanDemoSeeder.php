<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\ContentPlan\Module\ImportContentPlan;
use App\Enums\SocialAccount\Platform;
use App\Models\BrandProfile;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Sample data for "Ý tưởng content": the First Post and Luxe Hotel brand profiles and their 12-week plans,
 * read from their Google Sheets (or, offline, from the copies in tests/fixtures/content-plans).
 *
 *   php artisan db:seed --class=ContentPlanDemoSeeder
 */
class ContentPlanDemoSeeder extends Seeder
{
    private const array BRANDS = [
        [
            'name' => 'First Post',
            'channel' => 'First Post',
            'fixture' => 'first-post.csv',
            'sheet_url' => 'https://docs.google.com/spreadsheets/d/1-GfzN7wR_hSL1ZRXD7nXBYWq5E-tX7PWC9wlt2KkAng/edit?gid=684239779',
            'description' => 'Agency marketing đồng hành cùng doanh nghiệp: Branding & Strategy, Digital, PR, Event — một đầu mối cho cả chiến lược xuyên suốt.',
            'services' => "Branding & Strategy\nDigital marketing\nPR\nEvent (tất niên, YEP trọn gói)",
            'audience' => 'Chủ doanh nghiệp nhỏ và vừa, trưởng phòng marketing/nhân sự cần đối tác làm thương hiệu, truyền thông, sự kiện.',
            'tone' => 'Chuyên nghiệp, gần gũi, đưa insight cụ thể; không phô trương.',
            'taboos' => 'Không bịa số liệu, giá, khách hàng; không nêu tên thương hiệu khác; chỉ nêu dịch vụ có thật.',
            'hashtags' => '#FirstPost #MarketingAgency',
            'default_schedule' => [['day' => 2, 'time' => '20:00'], ['day' => 6, 'time' => '08:00']],
        ],
        [
            'name' => 'Luxe Hotel',
            'channel' => 'Luxe Hotel',
            'fixture' => 'luxe-hotel.csv',
            'sheet_url' => 'https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit?gid=1559621354',
            'description' => 'Boutique Beach Hotel tại An Thới, Nam đảo Phú Quốc. Tinh thần: Stay • Relax • Indulge.',
            'services' => 'Lưu trú khách sạn boutique ven biển (xác nhận số phòng, hạng phòng, tiện ích trước khi nêu).',
            'audience' => 'Cặp đôi, gia đình nhỏ, nhóm bạn tìm kỳ nghỉ chậm rãi ở Phú Quốc.',
            'tone' => 'Nhẹ nhàng, giàu cảm xúc, gợi trải nghiệm nghỉ dưỡng.',
            'taboos' => 'Không nêu giá, ưu đãi, tiện ích chưa xác nhận; dùng ảnh thật của khách sạn.',
            'hashtags' => '#LuxeHotel #PhuQuoc #AnThoi',
            'default_schedule' => [['day' => 3, 'time' => '19:00'], ['day' => 0, 'time' => '10:00']],
        ],
    ];

    public function run(): void
    {
        $workspace = Workspace::query()->oldest()->firstOrFail();

        foreach (self::BRANDS as $data) {
            $channel = SocialAccount::query()
                ->where('workspace_id', $workspace->id)
                ->where('platform', Platform::Facebook)
                ->where('display_name', 'ilike', "%{$data['channel']}%")
                ->first();

            $brand = BrandProfile::query()->updateOrCreate(
                ['workspace_id' => $workspace->id, 'name' => $data['name']],
                [
                    ...collect($data)->except(['channel', 'fixture'])->all(),
                    'social_account_id' => $channel?->id,
                    'approver_email' => $workspace->idea_approver_email,
                    'timezone' => 'Asia/Ho_Chi_Minh',
                ],
            );

            $result = ImportContentPlan::execute($brand, $this->csv($data));
            $this->command?->info("{$data['name']}: {$result['created']} new, {$result['updated']} updated, ".count($result['months']).' months.');
        }
    }

    /**
     * @param  array{sheet_url: string, fixture: string}  $data
     */
    private function csv(array $data): string
    {
        try {
            preg_match('~/d/([^/]+)/.*gid=(\d+)~', $data['sheet_url'], $match);
            $response = Http::timeout(15)->get("https://docs.google.com/spreadsheets/d/{$match[1]}/gviz/tq", ['tqx' => 'out:csv', 'gid' => $match[2]]);

            if ($response->successful() && str_contains($response->body(), 'Ngày đăng')) {
                return $response->body();
            }
        } catch (Throwable) {
            // Offline: fall back to the copy below.
        }

        return (string) file_get_contents(base_path("tests/fixtures/content-plans/{$data['fixture']}"));
    }
}
