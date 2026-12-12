<?php

declare(strict_types=1);

use App\Ai\Agents\PerformanceAdvisor;
use App\Models\AnalyticsPageDailyInsight;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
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
