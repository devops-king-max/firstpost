<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

beforeEach(function () {
    config(['trypost.self_hosted' => true]);

    $this->owner = User::factory()->create(['email' => 'owner@example.com']);
    $this->workspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->owner->account_id,
    ]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
});

/** A member of the workspace, its approver or not. */
function overviewSignInUser(bool $approver): User
{
    $user = workspaceMember(test()->workspace, 'member', ['email' => 'someone@example.com']);

    if ($approver) {
        test()->workspace->update(['idea_approver_email' => 'someone@example.com']);
    }

    return $user;
}

dataset('landing', [
    'approver' => [true, 'app.overview'],
    'non-approver' => [false, 'app.calendar'],
]);

test('signing in with a password lands on the right page', function (bool $approver, string $route) {
    $user = overviewSignInUser($approver);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('app.home'));

    $this->get(route('app.home'))->assertRedirect(route($route));
})->with('landing');

test('signing in with Google lands on the right page', function (bool $approver, string $route) {
    config(['services.google.client_id' => 'id', 'trypost.google_auth_enabled' => true]);
    $user = overviewSignInUser($approver);
    $google = (new SocialiteUser)->map(['id' => 'g-1', 'email' => $user->email, 'name' => $user->name]);
    $google->user = ['email_verified' => true];
    Socialite::shouldReceive('driver->user')->andReturn($google);

    $this->get(route('auth.google.callback'))->assertRedirect(route('app.home'));

    $this->get(route('app.home'))->assertRedirect(route($route));
})->with('landing');

test('switching workspace lands on the right page', function (bool $approver, string $route) {
    $user = overviewSignInUser($approver);

    $this->actingAs($user)->post(route('app.workspaces.switch', $this->workspace))
        ->assertRedirect(route('app.home'));

    $this->get(route('app.home'))->assertRedirect(route($route));
})->with('landing');

test('a flash message survives the hop through app home', function () {
    $this->actingAs($this->owner)
        ->withSession(['_flash' => ['old' => ['success'], 'new' => []], 'success' => 'Saved'])
        ->get(route('app.home'))
        ->assertRedirect(route('app.calendar'))
        ->assertSessionHas('success', 'Saved');
});
