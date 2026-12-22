<?php

declare(strict_types=1);

use App\Ai\Agents\PerformanceAdvisor;
use App\Models\User;
use App\Models\Workspace;

test('restarting the chat clears it, and the next question carries no history', function () {
    config(['trypost.self_hosted' => true]);
    PerformanceAdvisor::fake(['First answer', 'Second answer']);

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create(['account_id' => $user->account_id, 'user_id' => $user->id]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    connectAiTo($user->fresh());
    $this->actingAs($user->fresh());

    $page = visit(route('app.insights.performance'));
    waitFor($page, '@performance-chat-toggle');
    $page->click('@performance-chat-toggle');
    waitFor($page, '@performance-chat-input');
    $page->assertMissing('@performance-chat-restart')
        ->fill('@performance-chat-input', 'What went well?')
        ->keys('@performance-chat-input', 'Enter');
    waitForText($page, '@performance-chat-turn', 'First answer');

    $page->click('@performance-chat-restart');
    waitForGone($page, '@performance-chat-turn');
    $page->assertMissing('@performance-chat-restart')
        ->fill('@performance-chat-input', 'And next week?')
        ->keys('@performance-chat-input', 'Enter');
    waitForText($page, '@performance-chat-turn', 'Second answer');
    waitForCount($page, '@performance-chat-turn', 2);

    PerformanceAdvisor::assertPrompted(fn ($prompt): bool => $prompt->contains('And next week?') && ! $prompt->contains('What went well?'));
    $page->assertNoJavaScriptErrors();
});
