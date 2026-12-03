<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\RefreshRecentAnalytics;
use App\Actions\Analytics\ResolveAnalyticsAccountKey;
use App\Dto\Analytics\AccountDailyObservation;
use App\Enums\Analytics\MetricPrecision;
use App\Enums\Analytics\ObservationProvenance;
use App\Enums\SocialAccount\Platform;
use App\Jobs\Analytics\CollectAccountDailySnapshot;
use App\Jobs\Analytics\CollectPublicationMetrics;
use App\Jobs\Analytics\SyncPageInsights;
use App\Models\AnalyticsAccountDailySnapshot;
use App\Models\AnalyticsPublication;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Services\Analytics\Collectors\Followers\AbstractFollowerCollector;
use App\Services\Analytics\Collectors\Followers\FollowerCollectorFactory;
use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    config(['trypost.self_hosted' => false]);
    $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00:00', 'UTC'));

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['account_id' => $this->user->account_id, 'user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->user = $this->user->fresh();
    subscribeAccount($this->user->account);

    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id]);
});

function recentPublication(SocialAccount $channel, string $publishedAt): AnalyticsPublication
{
    return AnalyticsPublication::factory()->create([
        'workspace_id' => $channel->workspace_id,
        'social_account_id' => $channel->id,
        'platform' => $channel->platform,
        'provider_published_at' => $publishedAt,
    ]);
}

test('refresh re-reads followers, the last week of posts and Page insights', function () {
    Queue::fake();
    $recent = recentPublication($this->page, '2026-11-29 08:00:00');
    $tooNew = recentPublication($this->page, '2026-12-01 09:30:00');
    $old = recentPublication($this->page, '2026-11-01 08:00:00');

    $queued = app(RefreshRecentAnalytics::class)->execute($this->page);

    expect($queued)->toBe(1);
    Queue::assertPushed(CollectAccountDailySnapshot::class, fn ($job): bool => $job->refresh && $job->observationDate === '2026-12-01');
    Queue::assertPushed(CollectPublicationMetrics::class, fn ($job): bool => $job->publicationId === $recent->id && $job->refreshSameDay);
    Queue::assertNotPushed(CollectPublicationMetrics::class, fn ($job): bool => in_array($job->publicationId, [$tooNew->id, $old->id], true));
    Queue::assertPushed(SyncPageInsights::class);
});

test('refresh leaves X to its daily cadence', function () {
    $x = SocialAccount::factory()->create(['workspace_id' => $this->workspace->id, 'platform' => Platform::X]);
    Queue::fake();

    expect(app(RefreshRecentAnalytics::class)->execute($x))->toBe(0);
    Queue::assertNothingPushed();
});

test('a refresh reading replaces the follower count already read today', function () {
    AnalyticsAccountDailySnapshot::factory()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => $this->page->id,
        'social_account_key' => app(ResolveAnalyticsAccountKey::class)->for($this->page),
        'date' => '2026-12-01',
        'followers_count' => 6,
        'provenance' => ObservationProvenance::Actual,
    ]);

    $collector = new class extends AbstractFollowerCollector
    {
        public function collect(SocialAccount $account, CarbonImmutable $date): AccountDailyObservation
        {
            return new AccountDailyObservation($date, 9, ObservationProvenance::Actual, MetricPrecision::Exact, CarbonImmutable::now());
        }
    };
    $factory = Mockery::mock(FollowerCollectorFactory::class);
    $factory->shouldReceive('supports')->andReturnTrue();
    $factory->shouldReceive('for')->andReturn($collector);
    app()->instance(FollowerCollectorFactory::class, $factory);

    app()->call([new CollectAccountDailySnapshot($this->page->id, '2026-12-01'), 'handle']);
    expect(AnalyticsAccountDailySnapshot::query()->sole()->followers_count)->toBe(6);

    app()->call([new CollectAccountDailySnapshot($this->page->id, '2026-12-01', refresh: true), 'handle']);
    expect(AnalyticsAccountDailySnapshot::query()->sole()->followers_count)->toBe(9);
});

test('the refresh command runs every 15 minutes and reads Page insights every other run', function () {
    Queue::fake();

    $this->travelTo(CarbonImmutable::parse('2026-12-01 10:15:00', 'UTC'));
    $this->artisan('analytics:refresh-recent')->assertSuccessful();
    Queue::assertNotPushed(SyncPageInsights::class);

    $this->travelTo(CarbonImmutable::parse('2026-12-01 10:30:00', 'UTC'));
    $this->artisan('analytics:refresh-recent')->assertSuccessful();
    Queue::assertPushed(SyncPageInsights::class, 1);
    Queue::assertPushed(CollectAccountDailySnapshot::class, 2);

    $event = collect(app(Schedule::class)->events())
        ->first(fn ($event): bool => str_contains((string) $event->command, 'analytics:refresh-recent'));
    expect($event?->expression)->toBe('*/15 * * * *');
});

test('sync now on the Insights page refreshes every channel of the workspace', function () {
    $instagram = SocialAccount::factory()->create(['workspace_id' => $this->workspace->id, 'platform' => Platform::Instagram]);
    SocialAccount::factory()->facebook()->create();
    Queue::fake();

    $this->actingAs($this->user)
        ->post(route('app.insights.sync'))
        ->assertRedirect()
        ->assertSessionHas('flash.success');

    Queue::assertPushed(CollectAccountDailySnapshot::class, 2);
    Queue::assertPushed(CollectAccountDailySnapshot::class, fn ($job): bool => $job->socialAccountId === $instagram->id);
});
