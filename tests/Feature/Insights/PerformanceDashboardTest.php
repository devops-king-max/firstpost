<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use App\Actions\Analytics\Performance\SyncFacebookPageInsights;
use App\Exceptions\Analytics\AnalyticsCollectionException;
use App\Jobs\Analytics\SyncPageInsights;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    config(['trypost.self_hosted' => false]);
    $this->travelTo(CarbonImmutable::parse('2026-12-01 10:00:00', 'UTC'));

    $this->user = User::factory()->create(['timezone' => 'UTC']);
    $this->workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
    ]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->user = $this->user->fresh();
    subscribeAccount($this->user->account);

    $this->page = SocialAccount::factory()->facebook()->create([
        'workspace_id' => $this->workspace->id,
        'display_name' => 'First Post',
        'platform_user_id' => '12345',
    ]);
});

/** A Graph insights answer: one value per day, ending at the next day's 08:00 UTC. */
function graphDays(array $values, string $firstDay, array $extra = []): array
{
    $day = CarbonImmutable::parse($firstDay, 'UTC');

    return collect($values)->values()->map(fn ($value, int $index): array => [
        'value' => $value,
        'end_time' => $day->addDays($index + 1)->setTime(8, 0)->format('Y-m-d\TH:i:sO'),
        ...$extra,
    ])->all();
}

function fakeGraphInsights(array $byMetric, array $refused = []): void
{
    Http::fake(function (Request $request) use ($byMetric, $refused) {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
        $metric = $query['metric'] ?? '';
        $key = isset($query['breakdown']) ? "{$metric}:breakdown" : ($query['period'] !== 'day' ? "{$metric}:{$query['period']}" : $metric);

        if (in_array($metric, $refused, true)) {
            return Http::response(['error' => ['message' => '(#100) The value must be a valid insights metric', 'code' => 100]], 400);
        }

        return Http::response(['data' => [['name' => $metric, 'values' => $byMetric[$key] ?? []]]]);
    });
}

function insightRow(SocialAccount $page, string $date, array $metrics): AnalyticsPageDailyInsight
{
    return AnalyticsPageDailyInsight::query()->create([
        'workspace_id' => $page->workspace_id,
        'social_account_id' => $page->id,
        'date' => $date,
        'metrics' => $metrics,
        'collected_at' => now(),
    ]);
}

test('sync stores daily page insights with the follower split and rolling viewers', function () {
    fakeGraphInsights([
        'page_media_view:breakdown' => [
            ...graphDays([10, 30], '2026-11-29', ['is_from_followers' => '1']),
            ...graphDays([5, 15], '2026-11-29', ['is_from_followers' => '0']),
        ],
        'page_views_total' => graphDays([4, 6], '2026-11-29'),
        'page_daily_follows_unique' => graphDays([1, 2], '2026-11-29'),
        'page_actions_post_reactions_total' => graphDays([['like' => 2, 'love' => 1], []], '2026-11-29'),
        'page_total_media_view_unique:days_28' => graphDays([7, 9], '2026-11-29'),
    ], refused: ['page_messages_new_conversations_unique']);

    $result = app(SyncFacebookPageInsights::class)->execute(
        $this->page,
        CarbonImmutable::parse('2026-11-29'),
        CarbonImmutable::parse('2026-11-30'),
    );

    expect($result['days'])->toBe(2)
        ->and($result['skipped'])->toBe(['page_messages_new_conversations_unique']);

    $last = AnalyticsPageDailyInsight::query()->where('date', '2026-11-30')->sole();

    expect($last->metric('views'))->toBe(45.0)
        ->and($last->metric('views_from_followers'))->toBe(30.0)
        ->and($last->metric('views_from_non_followers'))->toBe(15.0)
        ->and($last->metric('page_visits'))->toBe(6.0)
        ->and($last->metric('follows'))->toBe(2.0)
        ->and($last->metric('viewers_28d'))->toBe(9.0)
        ->and($last->metric('new_conversations'))->toBeNull()
        ->and(AnalyticsPageDailyInsight::query()->where('date', '2026-11-29')->sole()->metric('reactions'))->toBe(3.0);

    Http::assertSent(fn (Request $request): bool => str_contains($request->url(), '/12345/insights'));
});

test('a second sync updates days instead of duplicating them', function () {
    $visits = 4;
    Http::fake(function (Request $request) use (&$visits) {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
        $values = $query['metric'] === 'page_views_total' ? graphDays([$visits], '2026-11-30') : [];

        return Http::response(['data' => [['values' => $values]]]);
    });
    $sync = app(SyncFacebookPageInsights::class);

    $sync->execute($this->page, CarbonImmutable::parse('2026-11-30'), CarbonImmutable::parse('2026-11-30'));
    $visits = 9;
    $sync->execute($this->page, CarbonImmutable::parse('2026-11-30'), CarbonImmutable::parse('2026-11-30'));

    expect(AnalyticsPageDailyInsight::query()->count())->toBe(1)
        ->and(AnalyticsPageDailyInsight::query()->sole()->metric('page_visits'))->toBe(9.0);
});

test('sync stops on an expired token instead of skipping metrics', function () {
    Http::fake(fn () => Http::response(['error' => ['message' => 'expired', 'code' => 190]], 401));

    app(SyncFacebookPageInsights::class)->execute($this->page, CarbonImmutable::parse('2026-11-29'), CarbonImmutable::parse('2026-11-30'));
})->throws(AnalyticsCollectionException::class);

test('the job reads 90 days the first time and a week after that', function () {
    fakeGraphInsights([]);
    (new SyncPageInsights($this->page->id))->handle(app(SyncFacebookPageInsights::class));

    Http::assertSent(function (Request $request): bool {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return (int) $query['since'] === CarbonImmutable::parse('2026-11-30', 'UTC')->subDays(90)->timestamp;
    });

    insightRow($this->page, '2026-11-30', ['views' => 1]);
    fakeGraphInsights([]);
    (new SyncPageInsights($this->page->id))->handle(app(SyncFacebookPageInsights::class));

    Http::assertSent(function (Request $request): bool {
        parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

        return (int) $query['since'] === CarbonImmutable::parse('2026-11-30', 'UTC')->subDays(7)->timestamp;
    });
});

test('dashboard totals the period and compares it with the one before', function () {
    insightRow($this->page, '2026-11-24', ['views' => 50, 'views_from_followers' => 30, 'views_from_non_followers' => 20, 'page_visits' => 10, 'follows' => 2, 'unfollows' => 1, 'engagements' => 5, 'viewers_7d' => 3]);
    insightRow($this->page, '2026-11-30', ['views' => 50, 'views_from_followers' => 30, 'views_from_non_followers' => 20, 'page_visits' => 10, 'follows' => 2, 'unfollows' => 0, 'engagements' => 5, 'viewers_7d' => 12, 'followers' => 40]);
    insightRow($this->page, '2026-11-20', ['views' => 40, 'page_visits' => 10, 'follows' => 1, 'unfollows' => 0, 'engagements' => 2, 'viewers_7d' => 6]);

    $dashboard = app(BuildPerformanceDashboard::class)->execute($this->workspace, $this->page, 7, 'UTC');
    $kpis = $dashboard['kpis'];

    expect($dashboard['range'])->toMatchArray(['start' => '2026-11-24', 'end' => '2026-11-30', 'previous_start' => '2026-11-17', 'previous_end' => '2026-11-23'])
        ->and($kpis['views'])->toBe(['value' => 100.0, 'previous' => 40.0, 'change' => 150.0])
        ->and($kpis['views_from_followers_pct'])->toBe(60.0)
        ->and($kpis['viewers']['value'])->toBe(12.0)
        ->and($kpis['viewers_estimated'])->toBeFalse()
        ->and($kpis['net_follows']['value'])->toBe(3.0)
        ->and($kpis['followers'])->toBe(40.0)
        ->and($kpis['engagement_rate']['value'])->toBe(10.0)
        ->and($kpis['page_visits']['change'])->toBe(100.0)
        ->and($dashboard['series'])->toHaveCount(7)
        ->and(collect($dashboard['weekdays'])->firstWhere('weekday', 1)['views'])->toBe(50.0);
});

test('viewers over 90 days are an estimate summed from daily counts', function () {
    insightRow($this->page, '2026-11-29', ['viewers' => 4]);
    insightRow($this->page, '2026-11-30', ['viewers' => 5]);

    $kpis = app(BuildPerformanceDashboard::class)->execute($this->workspace, $this->page, 90, 'UTC')['kpis'];

    expect($kpis['viewers']['value'])->toBe(9.0)
        ->and($kpis['viewers_estimated'])->toBeTrue();
});

test('the performance page renders the dashboard for the workspace Facebook Page', function () {
    insightRow($this->page, '2026-11-30', ['views' => 12]);

    $this->actingAs($this->user)
        ->get(route('app.insights.performance', ['days' => 7]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('insights/Performance')
            ->where('filters.channel', $this->page->id)
            ->where('filters.days', 7)
            ->where('facebookChannels.0.name', 'First Post')
            ->where('dashboard.kpis.views.value', 12)
            ->has('channels'));
});

test('the performance page rejects an unknown range', function () {
    $this->actingAs($this->user)
        ->get(route('app.insights.performance', ['days' => 5]))
        ->assertSessionHasErrors('days');
});

test('sync now on the performance page refreshes a workspace page only', function () {
    Queue::fake();
    $other = SocialAccount::factory()->facebook()->create();

    $this->actingAs($this->user)
        ->post(route('app.insights.performance.sync'), ['channel' => $this->page->id])
        ->assertRedirect();

    Queue::assertPushed(SyncPageInsights::class, fn (SyncPageInsights $job): bool => $job->socialAccountId === $this->page->id);

    $this->actingAs($this->user)
        ->post(route('app.insights.performance.sync'), ['channel' => $other->id])
        ->assertNotFound();
});
