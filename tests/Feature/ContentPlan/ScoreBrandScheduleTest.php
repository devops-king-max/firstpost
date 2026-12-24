<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\ScoreBrandSchedule;
use App\Models\AnalyticsPublication;
use App\Models\AnalyticsPublicationDailySnapshot;
use App\Models\BrandProfile;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

const SCORED_TIMEZONE = 'Asia/Ho_Chi_Minh';

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id]);
    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => $this->page->id,
        'name' => 'First Post',
        'timezone' => SCORED_TIMEZONE,
    ]);
});

/** A past instant at the given weekday and time in the brand's zone, one to two weeks ago. */
function recentSlot(int $day, int $hour, int $minute = 0): CarbonImmutable
{
    return CarbonImmutable::now(SCORED_TIMEZONE)->subWeeks(2)->startOfDay()->next($day)->setTime($hour, $minute);
}

function scoredPosts(SocialAccount $page, CarbonImmutable $publishedAt, int $count, ?int $engagements): void
{
    for ($i = 0; $i < $count; $i++) {
        $publication = AnalyticsPublication::factory()->create([
            'workspace_id' => $page->workspace_id,
            'social_account_id' => $page->id,
            'social_account_key' => $page->id,
            'platform' => $page->platform,
            'network' => $page->platform->network(),
            'platform_user_id' => $page->platform_user_id,
            'provider_published_at' => $publishedAt->utc(),
        ]);

        AnalyticsPublicationDailySnapshot::factory()->create([
            'publication_id' => $publication->id,
            'engagement_count' => $engagements,
        ]);
    }
}

/**
 * @param  list<array{day: int, time: string}>  $schedule
 * @return list<array<string, mixed>>
 */
function scoresFor(BrandProfile $brand, array $schedule): array
{
    $brand->update(['default_schedule' => $schedule]);

    return app(ScoreBrandSchedule::class)->execute($brand->fresh());
}

test('each schedule entry is compared with the Page average', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 9), 3, 150);
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20, 59), 3, 50);
    scoredPosts($this->page, recentSlot(CarbonInterface::SATURDAY, 11), 2, 100);

    [$above, $below, $thin] = scoresFor($this->brand, [
        ['day' => CarbonInterface::TUESDAY, 'time' => '09:00'],
        ['day' => CarbonInterface::THURSDAY, 'time' => '20:00'],
        ['day' => CarbonInterface::SATURDAY, 'time' => '11:00'],
    ]);

    expect($above)->toMatchArray(['state' => 'above', 'posts' => 3, 'average_engagements' => 150.0, 'difference_percent' => 50])
        ->and($below)->toMatchArray(['state' => 'below', 'posts' => 3, 'difference_percent' => -50])
        ->and($thin)->toMatchArray(['state' => 'not_enough_data', 'posts' => 2, 'average_engagements' => null, 'difference_percent' => null, 'suggestion' => null]);
});

test('a brand without a channel reports no_channel', function () {
    $this->brand->update(['social_account_id' => null]);

    [$score] = scoresFor($this->brand, [['day' => CarbonInterface::TUESDAY, 'time' => '09:00']]);

    expect($score)->toMatchArray(['state' => 'no_channel', 'posts' => 0, 'difference_percent' => null, 'suggestion' => null]);
});

test('a post published late in the UTC evening belongs to the next day in the brand zone', function () {
    $publishedAt = CarbonImmutable::now('UTC')->subWeeks(2)->setTime(23, 30);
    scoredPosts($this->page, $publishedAt, 3, 10);

    [$nextDay, $utcDay] = scoresFor($this->brand, [
        ['day' => $publishedAt->addDay()->dayOfWeek, 'time' => '06:00'],
        ['day' => $publishedAt->dayOfWeek, 'time' => '23:00'],
    ]);

    expect($nextDay['posts'])->toBe(3)
        ->and($utcDay['posts'])->toBe(0);
});

test('old posts, other Pages, other workspaces and unread posts are not counted', function () {
    $slot = recentSlot(CarbonInterface::TUESDAY, 9);
    scoredPosts($this->page, $slot, 3, 100);
    scoredPosts($this->page, $slot->subWeeks(13), 3, 900);
    scoredPosts($this->page, $slot, 2, null);
    scoredPosts(SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id]), $slot, 3, 900);
    scoredPosts(SocialAccount::factory()->facebook()->create(), $slot, 3, 900);

    [$score] = scoresFor($this->brand, [['day' => CarbonInterface::TUESDAY, 'time' => '09:00']]);

    expect($score)->toMatchArray(['posts' => 3, 'average_engagements' => 100.0, 'difference_percent' => 0]);
});

test('a weak entry is offered the best time that is not in the schedule yet', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 6, 10);
    scoredPosts($this->page, recentSlot(CarbonInterface::MONDAY, 8), 3, 300);
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 19), 3, 200);
    scoredPosts($this->page, recentSlot(CarbonInterface::WEDNESDAY, 10), 3, 150);
    scoredPosts($this->page, recentSlot(CarbonInterface::FRIDAY, 10), 2, 250);

    [$weak, $strong] = scoresFor($this->brand, [
        ['day' => CarbonInterface::THURSDAY, 'time' => '20:00'],
        ['day' => CarbonInterface::MONDAY, 'time' => '08:00'],
    ]);

    expect($weak['suggestion'])->toBe(['day' => CarbonInterface::TUESDAY, 'time' => '19:00'])
        ->and($strong['suggestion'])->toBeNull();
});

test('no time is offered when every good time is already in the schedule', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 3, 10);
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 19), 3, 200);

    [$weak] = scoresFor($this->brand, [
        ['day' => CarbonInterface::THURSDAY, 'time' => '20:00'],
        ['day' => CarbonInterface::TUESDAY, 'time' => '19:30'],
    ]);

    expect($weak['state'])->toBe('below')
        ->and($weak['suggestion'])->toBeNull();
});

test('an entry less than twenty percent below the average is offered nothing', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 3, 90);
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 19), 3, 110);

    [$score] = scoresFor($this->brand, [['day' => CarbonInterface::THURSDAY, 'time' => '20:00']]);

    expect($score)->toMatchArray(['state' => 'below', 'difference_percent' => -10, 'suggestion' => null]);
});

test('the brand page sends the scores after the page itself', function () {
    $this->brand->update(['default_schedule' => [['day' => CarbonInterface::TUESDAY, 'time' => '09:00']]]);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.brands', ['brand' => $this->brand->id]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('content-plans/Brands')
            ->missing('scheduleScores')
            ->loadDeferredProps(fn ($reload) => $reload
                ->has('scheduleScores', 1)
                ->where('scheduleScores.0.state', 'not_enough_data')));
});

test('another workspace brand is neither shown nor changed', function () {
    $foreign = BrandProfile::query()->create([
        'workspace_id' => Workspace::factory()->create()->id,
        'name' => 'Foreign',
        'default_schedule' => [['day' => CarbonInterface::TUESDAY, 'time' => '09:00']],
    ]);

    $this->actingAs($this->user)
        ->get(route('app.content-plans.brands', ['brand' => $foreign->id]))
        ->assertInertia(fn ($page) => $page->where('brand.id', $this->brand->id));

    $this->actingAs($this->user)
        ->put(route('app.content-plans.brands.update', $foreign), ['name' => 'Taken', 'timezone' => SCORED_TIMEZONE])
        ->assertNotFound();
});

test('a difference that rounds to nothing is neither above nor below', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 9), 3, 1000);
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 3, 1006);

    [$justUnder, $justOver] = scoresFor($this->brand, [
        ['day' => CarbonInterface::TUESDAY, 'time' => '09:00'],
        ['day' => CarbonInterface::THURSDAY, 'time' => '20:00'],
    ]);

    expect($justUnder)->toMatchArray(['state' => 'average', 'difference_percent' => 0])
        ->and($justOver)->toMatchArray(['state' => 'average', 'difference_percent' => 0]);
});

test('a Page whose posts drew no engagement is level, not above average', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 9), 3, 0);

    [$score] = scoresFor($this->brand, [['day' => CarbonInterface::TUESDAY, 'time' => '09:00']]);

    expect($score)->toMatchArray(['state' => 'average', 'difference_percent' => 0, 'suggestion' => null]);
});

test('a time below the Page average is never offered, even when it beats the weak one', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 3, 10);
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 19), 3, 50);
    scoredPosts($this->page, recentSlot(CarbonInterface::MONDAY, 8), 3, 200);

    [$weak] = scoresFor($this->brand, [
        ['day' => CarbonInterface::THURSDAY, 'time' => '20:00'],
        ['day' => CarbonInterface::MONDAY, 'time' => '08:00'],
    ]);

    expect($weak['state'])->toBe('below')
        ->and($weak['suggestion'])->toBeNull();
});

test('an entry exactly twenty percent below the average is offered a better time', function () {
    scoredPosts($this->page, recentSlot(CarbonInterface::THURSDAY, 20), 3, 80);
    scoredPosts($this->page, recentSlot(CarbonInterface::TUESDAY, 19), 3, 120);

    [$score] = scoresFor($this->brand, [['day' => CarbonInterface::THURSDAY, 'time' => '20:00']]);

    expect($score['difference_percent'])->toBe(-20)
        ->and($score['suggestion'])->toBe(['day' => CarbonInterface::TUESDAY, 'time' => '19:00']);
});

test('the window reaches back ninety days and no further', function () {
    $inside = CarbonImmutable::now(SCORED_TIMEZONE)->subDays(ScoreBrandSchedule::LOOKBACK_DAYS - 1);
    $outside = CarbonImmutable::now(SCORED_TIMEZONE)->subDays(ScoreBrandSchedule::LOOKBACK_DAYS + 1);
    scoredPosts($this->page, $inside, 3, 10);
    scoredPosts($this->page, $outside, 3, 10);

    [$recent, $old] = scoresFor($this->brand, [
        ['day' => $inside->dayOfWeek, 'time' => $inside->format('H:00')],
        ['day' => $outside->dayOfWeek, 'time' => $outside->format('H:00')],
    ]);

    expect(ScoreBrandSchedule::LOOKBACK_DAYS)->toBe(90)
        ->and($recent['posts'])->toBe(3)
        ->and($old['posts'])->toBe(0);
});
