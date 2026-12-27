<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;

function sidebarMascotUser(): User
{
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create([
        'account_id' => $user->account_id,
        'user_id' => $user->id,
    ]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    subscribeAccount($user->account);

    return $user->fresh();
}

test('the mascot stands on the line above the user menu and leaves when the sidebar is collapsed', function () {
    $this->actingAs(sidebarMascotUser());

    $page = visit(route('app.create.ideas.index'))->resize(1440, 900);
    waitFor($page, '@sidebar-mascot');
    waitForState($page, '@sidebar-mascot', "Math.abs(element.getBoundingClientRect().bottom - document.querySelector('[data-testid=\"sidebar-workspace-menu\"]').parentElement.getBoundingClientRect().top) < 1");

    $page->click('@sidebar-footer-toggle');
    waitForState($page, '@sidebar-mascot', "getComputedStyle(element).display === 'none'");

    $page->assertNoJavaScriptErrors();
});
