<?php

declare(strict_types=1);

use App\Mcp\Servers\TryPostServer;
use App\Mcp\Tools\Idea\RequestIdeaApprovalTool;
use App\Models\Idea;
use App\Models\User;
use App\Models\Workspace;

test('the tool reports a missing approver instead of publishing', function () {
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create(['user_id' => $user->id, 'idea_approver_email' => null]);
    $workspace->members()->attach($user->id, membershipPivot('member'));
    $user->update(['current_workspace_id' => $workspace->id]);
    $idea = Idea::factory()->create(['workspace_id' => $workspace->id, 'body' => 'Hello']);

    TryPostServer::actingAs($user)
        ->tool(RequestIdeaApprovalTool::class, ['idea_id' => $idea->id, 'channel_ids' => ['x']])
        ->assertHasErrors();
});
