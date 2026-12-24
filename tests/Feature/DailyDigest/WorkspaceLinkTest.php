<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;

beforeEach(function () {
    config(['trypost.self_hosted' => true]);
    $this->first = Workspace::factory()->create();
    $this->boss = workspaceMember($this->first, 'admin');
    $this->second = Workspace::factory()->create(['account_id' => $this->first->account_id]);
    $this->second->members()->attach($this->boss->id, membershipPivot('admin'));
});

test('a link from the email switches to its workspace and lands on the fixed page', function (string $destination, string $route) {
    $this->actingAs($this->boss)
        ->get(route('app.workspace-links.show', [$this->second, $destination]))
        ->assertRedirect(route($route));

    expect($this->boss->fresh()->current_workspace_id)->toBe($this->second->id);
})->with([
    ['approvals', 'app.approvals.index'],
    ['overview', 'app.overview'],
    ['calendar', 'app.calendar'],
    ['channels', 'app.workspace.channels'],
]);

test('someone outside the workspace is refused and keeps their workspace', function () {
    $outsider = User::factory()->create();
    $before = $outsider->current_workspace_id;

    $this->actingAs($outsider)->get(route('app.workspace-links.show', [$this->second, 'approvals']))->assertForbidden();

    expect($outsider->fresh()->current_workspace_id)->toBe($before);
});

test('only the listed destinations exist', function () {
    $this->actingAs($this->boss)->get("workspaces/{$this->second->id}/open/billing")->assertNotFound();
});

test('a signed out visitor signs in first', function () {
    $this->get(route('app.workspace-links.show', [$this->second, 'approvals']))->assertRedirect(route('login'));
});
