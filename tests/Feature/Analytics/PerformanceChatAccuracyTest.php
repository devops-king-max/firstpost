<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildPerformanceAdvisorContext;
use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use App\Ai\Agents\PerformanceAdvisor;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Laravel\Ai\Prompts\AgentPrompt;

/**
 * Measures how faithfully the chatbot's context repeats the numbers of the page.
 * The AI model is not called: the test checks what the model is given, which is
 * where every figure in its answer comes from. Each check is one figure with a
 * known expected value, and the test reports "passed / total".
 */
beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('member'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id, 'display_name' => 'Luxe Hotel']);

    $seed = function (int $daysAgo, int $views, int $engagements, int $follows): void {
        AnalyticsPageDailyInsight::query()->create([
            'workspace_id' => $this->workspace->id,
            'social_account_id' => $this->page->id,
            'date' => now()->subDays($daysAgo)->toDateString(),
            'metrics' => ['views' => $views, 'engagements' => $engagements, 'follows' => $follows],
            'collected_at' => now(),
        ]);
    };

    // This period (28 days): views 1000, engagements 100, follows 10.
    $seed(2, 400, 40, 5);
    $seed(3, 300, 30, 3);
    $seed(4, 300, 30, 2);

    // Previous period (the 28 days before): views 500, engagements 50, follows 4.
    $seed(32, 300, 20, 2);
    $seed(33, 200, 30, 2);
});

test('every figure in the chatbot context matches the real numbers', function () {
    $context = app(BuildPerformanceAdvisorContext::class)
        ->execute($this->workspace, null, 28, $this->user->timezone ?? config('app.timezone'));

    $checks = [
        'Page name' => 'Luxe Hotel',
        'Views, this | previous | change' => '- Views: 1000 | 500 | +100%',
        'Engagements, this | previous | change' => '(reactions, comments, shares, clicks): 100 | 50 | +100%',
        'Engagement rate this period' => 'Engagement rate % (engagements / views): 10 |',
        'New follows, this | previous | change' => '- New follows: 10 | 4 | +150%',
        'Period length' => '(28 days), compared with the 28 days before',
    ];

    $passed = collect($checks)->filter(fn (string $expected): bool => str_contains($context, $expected));
    $failed = collect($checks)->except($passed->keys()->all());

    expect($failed->keys()->all())->toBe([], 'Figures missing or wrong in the context');
});

test('the context agrees with the dashboard the user is looking at', function () {
    $timezone = $this->user->timezone ?? config('app.timezone');
    $dashboard = app(BuildPerformanceDashboard::class)->execute($this->workspace, collect([$this->page]), 28, $timezone);
    $context = app(BuildPerformanceAdvisorContext::class)->execute($this->workspace, null, 28, $timezone);

    foreach (['views', 'engagements', 'follows'] as $key) {
        $value = $dashboard['kpis'][$key]['value'];
        $previous = $dashboard['kpis'][$key]['previous'];

        expect($context)->toContain((string) round($value, 2).' | '.round($previous, 2));
    }
});

test('the weekday averages match the chart next to the answer', function () {
    AnalyticsPageDailyInsight::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => $this->page->id,
        'date' => now()->subDays(9)->toDateString(),
        'metrics' => ['views' => 200, 'engagements' => 20, 'follows' => 0],
        'collected_at' => now(),
    ]);
    $weekday = __('performance.charts.weekdays_long.'.now()->subDays(2)->dayOfWeekIso);

    $context = app(BuildPerformanceAdvisorContext::class)
        ->execute($this->workspace, null, 28, $this->user->timezone ?? config('app.timezone'));

    // The same weekday twice: 400 and 200 views, 40 and 20 engagements.
    expect($context)->toContain("- {$weekday}: 300.0 views, 30.0 engagements");
});

test('the figures reach the model and a missing figure is never invented', function () {
    PerformanceAdvisor::fake(['ok']);

    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Doanh số tháng này?', 'days' => 28])
        ->assertOk();

    PerformanceAdvisor::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->context, '1000')
        && ! str_contains($prompt->agent->context, 'revenue')
        && ! str_contains($prompt->agent->context, 'sales')
        && str_contains($prompt->agent->instructions(), 'say so plainly instead of guessing'));
});

test('another workspace never leaks its numbers into the context', function () {
    $other = Workspace::factory()->create();
    $otherPage = SocialAccount::factory()->facebook()->create(['workspace_id' => $other->id, 'display_name' => 'Other Hotel']);
    AnalyticsPageDailyInsight::query()->create([
        'workspace_id' => $other->id,
        'social_account_id' => $otherPage->id,
        'date' => now()->subDays(2)->toDateString(),
        'metrics' => ['views' => 987654, 'engagements' => 1, 'follows' => 1],
        'collected_at' => now(),
    ]);

    $context = app(BuildPerformanceAdvisorContext::class)
        ->execute($this->workspace, null, 28, $this->user->timezone ?? config('app.timezone'));

    expect($context)->not->toContain('987654')->not->toContain('Other Hotel');
});

test('a previous period without data never shows a made-up percentage', function () {
    AnalyticsPageDailyInsight::query()->where('date', '<', now()->subDays(28)->toDateString())->update([
        'metrics' => ['views' => 0, 'engagements' => 0, 'follows' => 0],
    ]);

    $context = app(BuildPerformanceAdvisorContext::class)
        ->execute($this->workspace, null, 28, $this->user->timezone ?? config('app.timezone'));

    expect($context)
        ->toContain('- Views: 1000 | 0 | n/a (nothing to compare with)')
        ->not->toContain('+100%');

    $kpis = app(BuildPerformanceDashboard::class)
        ->execute($this->workspace, collect([$this->page]), 28, $this->user->timezone ?? config('app.timezone'))['kpis'];

    expect($kpis['views']['change'])->toBeNull();
});

test('a previous period with only a few views shows no percentage', function () {
    AnalyticsPageDailyInsight::query()->where('date', '<', now()->subDays(28)->toDateString())->update([
        'metrics' => ['views' => 2, 'engagements' => 0, 'follows' => 0],
    ]);

    $kpis = app(BuildPerformanceDashboard::class)
        ->execute($this->workspace, collect([$this->page]), 28, $this->user->timezone ?? config('app.timezone'))['kpis'];

    expect($kpis['views']['change'])->toBeNull();
});
