<?php

declare(strict_types=1);

use App\Ai\Agents\PerformanceAdvisor;
use App\Enums\Analytics\AdvisorChart;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Analytics\AdvisorReply;
use Laravel\Ai\Prompts\AgentPrompt;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('member'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->page = SocialAccount::factory()->facebook()->create(['workspace_id' => $this->workspace->id, 'display_name' => 'Luxe Hotel']);
});

test('the chatbot answers from the numbers of the page, read on the server', function () {
    AnalyticsPageDailyInsight::query()->create([
        'workspace_id' => $this->workspace->id,
        'social_account_id' => $this->page->id,
        'date' => now()->subDays(2)->toDateString(),
        'metrics' => ['views' => 321, 'engagements' => 12, 'follows' => 4],
        'collected_at' => now(),
    ]);
    PerformanceAdvisor::fake(['Lượt xem đang tốt.']);

    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), [
            'message' => 'Nhận xét nhanh về kỳ này',
            'history' => [['role' => 'user', 'content' => 'xin chào'], ['role' => 'assistant', 'content' => 'chào bạn']],
            'days' => 28,
        ])
        ->assertOk()
        ->assertJson(['reply' => 'Lượt xem đang tốt.']);

    PerformanceAdvisor::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->context, 'Luxe Hotel')
        && str_contains($prompt->agent->context, '321')
        && str_contains($prompt->prompt, 'Nhận xét nhanh về kỳ này')
        && str_contains($prompt->prompt, 'chào bạn'));
});

test('without data the chatbot is told there is nothing to read', function () {
    PerformanceAdvisor::fake(['Chưa có số liệu.']);

    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Tình hình sao?'])
        ->assertOk();

    PerformanceAdvisor::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->context, 'no data yet'));
});

test('the chatbot needs a message and a known range', function () {
    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => '', 'days' => 5])
        ->assertJsonValidationErrors(['message', 'days']);
});

test('guests cannot use the chatbot', function () {
    $this->postJson(route('app.insights.performance.chat'), ['message' => 'hi'])->assertUnauthorized();
});

/** Two days with numbers this period and one in the period before. */
$seedInsights = function (object $test): void {
    foreach ([2 => 300, 3 => 100, 32 => 200] as $daysAgo => $views) {
        AnalyticsPageDailyInsight::query()->create([
            'workspace_id' => $test->workspace->id,
            'social_account_id' => $test->page->id,
            'date' => now()->subDays($daysAgo)->toDateString(),
            'metrics' => ['views' => $views, 'engagements' => 20, 'follows' => 2],
            'collected_at' => now(),
        ]);
    }
};

test('an answer brings the charts the model picked, with the real numbers and no tags in the text', function () use ($seedInsights) {
    $seedInsights($this);
    PerformanceAdvisor::fake(["Lượt xem tăng gấp đôi.\n[[charts: overview, made_up, trend, weekdays]]"]);

    $response = $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Nhận xét nhanh', 'days' => 28])
        ->assertOk()
        ->assertJsonPath('reply', 'Lượt xem tăng gấp đôi.')
        ->assertJsonPath('report_url', null)
        ->assertJsonCount(2, 'charts')
        ->assertJsonPath('charts.0.type', 'overview')
        ->assertJsonPath('charts.1.type', 'trend')
        ->assertJsonCount(28, 'charts.1.rows');

    expect($response->json('charts.0.rows.0'))->toEqual([
        'label' => __('performance.kpi.views', locale: $this->user->locale->value), 'value' => 400, 'previous' => 200, 'change' => 100,
    ]);
});

test('every chart the model may pick can be built', function (AdvisorChart $chart) use ($seedInsights) {
    $seedInsights($this);
    PerformanceAdvisor::fake(["ok\n[[charts: {$chart->value}]]"]);

    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Nhận xét nhanh'])
        ->assertOk();

    PerformanceAdvisor::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->instructions(), "- {$chart->value}: "));
})->with(AdvisorChart::cases());

test('without data an answer has no chart and no report', function () {
    PerformanceAdvisor::fake(["Chưa có số liệu.\n[[charts: overview]]\n[[report]]"]);

    $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Gửi báo cáo'])
        ->assertOk()
        ->assertExactJson(['reply' => 'Chưa có số liệu.', 'charts' => [], 'report_url' => null, 'review_url' => null, 'follow_ups' => []]);
});

test('a report the user asks for downloads as Excel with the numbers of that period', function () use ($seedInsights) {
    $seedInsights($this);
    PerformanceAdvisor::fake(["Báo cáo đính kèm.\n[[report]]"]);

    $url = $this->actingAs($this->user)
        ->postJson(route('app.insights.performance.chat'), ['message' => 'Gửi báo cáo', 'channel' => $this->page->id, 'days' => 7])
        ->assertOk()
        ->json('report_url');

    expect($url)->toBe(route('app.insights.performance.report', ['channel' => $this->page->id, 'days' => 7]));

    $file = tempnam(sys_get_temp_dir(), 'report');
    file_put_contents($file, $this->get($url)->assertOk()->streamedContent());
    $zip = new ZipArchive;
    $zip->open($file);
    $sheet = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();
    unlink($file);

    expect(simplexml_load_string($sheet))->not->toBeFalse()
        ->and($sheet)->toContain('Luxe Hotel')->toContain('<v>400</v>');
});

test('the report never holds another workspace', function () {
    $other = SocialAccount::factory()->facebook()->create(['display_name' => 'Other Hotel']);

    $content = $this->actingAs($this->user)
        ->get(route('app.insights.performance.report', ['channel' => $other->id]))
        ->assertOk()
        ->streamedContent();
    $file = tempnam(sys_get_temp_dir(), 'report');
    file_put_contents($file, $content);
    $zip = new ZipArchive;
    $zip->open($file);
    $sheet = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();
    unlink($file);

    expect($sheet)->toContain('Luxe Hotel')->not->toContain('Other Hotel');
});

test('guests cannot download the report', function () {
    $this->get(route('app.insights.performance.report'))->assertRedirect(route('login'));
});

test('the review and follow-up tags become data and never reach the text', function () {
    $reply = AdvisorReply::parse("Views fell.\n[[review]]\n[[next: Which day? | Which post? | Extra?]]");

    expect($reply->text)->toBe('Views fell.')
        ->and($reply->review)->toBeTrue()
        ->and($reply->followUps)->toBe(['Which day?', 'Which post?']);
});

test('the review page renders for the signed-in user', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create(['user_id' => $user->id]);
    $workspace->members()->attach($user->id, membershipPivot('member'));
    $user->update(['current_workspace_id' => $workspace->id]);

    $this->actingAs($user)
        ->get(route('app.insights.performance.review', ['days' => 7]))
        ->assertOk()
        ->assertSee(__('performance.review.title'));
});
