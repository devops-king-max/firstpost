<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\SocialAccount\Platform;
use App\Models\AnalyticsPublication;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Carbon\CarbonImmutable;

test('each top post says whether it can be refreshed and links its existing refresh', function () {
    $workspace = Workspace::factory()->create();
    [$branded, $other] = SocialAccount::factory()->facebook()->count(2)->create(['workspace_id' => $workspace->id]);
    $brand = BrandProfile::query()->create(['workspace_id' => $workspace->id, 'social_account_id' => $branded->id, 'name' => 'First Post']);

    [$fresh, $refreshed, $unbranded, $textless] = collect([$branded, $branded, $other, $branded])
        ->map(fn (SocialAccount $page): AnalyticsPublication => AnalyticsPublication::factory()->create([
            'workspace_id' => $workspace->id,
            'social_account_id' => $page->id,
            'social_account_key' => $page->id,
            'network' => Platform::Facebook->network(),
            'platform' => Platform::Facebook,
            'platform_user_id' => $page->platform_user_id,
        ]));

    $textless->update(['excerpt' => null]);

    $month = CarbonImmutable::now('UTC')->startOfMonth();
    $plan = ContentPlan::query()->create(['workspace_id' => $workspace->id, 'brand_profile_id' => $brand->id, 'month' => $month->toDateString()]);
    $plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::AiDraft, 'source_publication_id' => $refreshed->id]);

    $rows = collect(app(BuildPerformanceDashboard::class)->topPosts(
        $workspace,
        collect([$branded, $other]),
        CarbonImmutable::now('UTC')->subDays(7)->startOfDay(),
        CarbonImmutable::now('UTC')->startOfDay(),
        'UTC',
    ))->keyBy('id');

    expect($rows[$fresh->id])->toMatchArray(['can_refresh' => true, 'refresh_url' => null])
        ->and($rows[$refreshed->id])->toMatchArray([
            'can_refresh' => false,
            'refresh_url' => route('app.content-plans.index', ['brand' => $brand->id, 'month' => $month->format('Y-m')]),
        ])
        ->and($rows[$unbranded->id])->toMatchArray(['can_refresh' => false, 'refresh_url' => null])
        ->and($rows[$textless->id])->toMatchArray(['can_refresh' => false, 'refresh_url' => null]);
});
