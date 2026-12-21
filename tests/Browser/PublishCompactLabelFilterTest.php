<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceLabel;

/**
 * @return array{0: User, 1: WorkspaceLabel}
 */
function compactLabelFilterSetup(): array
{
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create(['account_id' => $user->account_id, 'user_id' => $user->id]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    subscribeAccount($user->account);

    return [$user, WorkspaceLabel::factory()->create(['workspace_id' => $workspace->id, 'name' => 'Campaign'])];
}

test('the label filter is reachable on a phone-width list, board and calendar', function (string $routeName, array $parameters) {
    [$user] = compactLabelFilterSetup();
    $this->actingAs($user);

    $page = visit(route($routeName, $parameters))->resize(375, 800);
    waitFor($page, '@posts-label-filter');

    $page->assertPresent('@posts-label-filter')
        ->assertNoJavaScriptErrors();
})->with([
    'list' => ['app.posts.index', ['tab' => 'drafts']],
    'board' => ['app.posts.board', []],
    'calendar' => ['app.calendar', []],
]);

test('the compact filter and more buttons of the publish header have names', function () {
    [$user] = compactLabelFilterSetup();
    $this->actingAs($user);

    $page = visit(route('app.posts.index', ['tab' => 'drafts']))->resize(375, 800);
    waitFor($page, '@publish-menu');

    $page->assertScript('document.querySelector("[data-testid=publish-menu]").getAttribute("aria-label")', __('posts.publish.menu.filters'))
        ->assertNoJavaScriptErrors();
});
