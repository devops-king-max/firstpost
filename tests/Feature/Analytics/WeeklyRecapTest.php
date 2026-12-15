<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildWeeklyRecap;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->travelTo(now('UTC')->startOfDay()->addHours(10));

    $this->user = User::factory()->create(['timezone' => 'UTC']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('member'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id]);
});

function recapInsight(object $test, int $daysAgo, array $metrics): void
{
    AnalyticsPageDailyInsight::query()->create([
        'workspace_id' => $test->workspace->id,
        'social_account_id' => $test->page->id,
        'date' => now('UTC')->subDays($daysAgo)->toDateString(),
        'metrics' => $metrics,
        'collected_at' => now(),
    ]);
}

function recapPost(object $test, string $state, mixed $publishedAt): void
{
    Post::factory()->{$state}()->create(['workspace_id' => $test->workspace->id])
        ->forceFill(['social_account_id' => $test->page->id, 'published_at' => $publishedAt])
        ->save();
}

test('the recap covers the last seven full days: posts that went out, unique viewers and new contacts', function () {
    foreach (range(2, 7) as $daysAgo) {
        recapInsight($this, $daysAgo, ['viewers' => 10, 'new_conversations' => 1]);
    }
    recapInsight($this, 1, ['viewers' => 10, 'viewers_7d' => 40, 'new_conversations' => 1]);
    recapInsight($this, 8, ['viewers' => 999, 'new_conversations' => 99]);

    recapPost($this, 'published', now()->subDays(2));
    recapPost($this, 'published', now());
    recapPost($this, 'published', now()->subDays(9));

    $recap = app(BuildWeeklyRecap::class)->execute($this->workspace, collect([$this->page]), 'UTC');

    expect($recap['start'])->toBe(now('UTC')->subDays(7)->toDateString())
        ->and($recap['end'])->toBe(now('UTC')->subDay()->toDateString())
        ->and($recap['posts'])->toBe(1)
        ->and($recap['viewers'])->toBe(40)
        ->and($recap['new_contacts'])->toBe(7)
        ->and($recap['series'])->toHaveCount(7);
});

test('without the rolling seven-day figure the recap adds up the daily viewers', function () {
    recapInsight($this, 1, ['viewers' => 5]);
    recapInsight($this, 3, ['viewers' => 7]);

    $recap = app(BuildWeeklyRecap::class)->execute($this->workspace, collect([$this->page]), 'UTC');

    expect($recap['viewers'])->toBe(12)
        ->and($recap['new_contacts'])->toBeNull()
        ->and($recap['posts'])->toBe(0);
});

test('the insights page sends the recap for the channels it shows', function () {
    recapInsight($this, 1, ['viewers' => 5, 'viewers_7d' => 9]);

    $this->actingAs($this->user)
        ->get(route('app.insights'))
        ->assertInertia(fn (AssertableInertia $page) => $page->where('weeklyRecap.viewers', 9));
});
