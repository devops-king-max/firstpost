<?php

declare(strict_types=1);

use App\Models\Account;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    config(['trypost.self_hosted' => true]);

    $account = Account::factory()->create();
    $owner = User::factory()->create(['account_id' => $account->id]);
    $account->update(['owner_id' => $owner->id]);
    $this->workspace = Workspace::factory()->create(['user_id' => $owner->id, 'account_id' => $account->id]);
    $this->workspace->members()->attach($owner->id, membershipPivot('admin'));

    $this->member = workspaceMember($this->workspace, 'member', ['password' => 'Temporary-pass-1']);
    $this->member->forceFill(['must_change_password' => true])->save();
});

test('a user who must change their password is sent to the change page from any app page', function () {
    $this->actingAs($this->member)
        ->get(route('app.calendar'))
        ->assertRedirect(route('password.change'));

    $this->actingAs($this->member)
        ->get(route('app.members'))
        ->assertRedirect(route('password.change'));
});

test('a json request is refused until the password is changed', function () {
    $this->actingAs($this->member)
        ->getJson(route('app.calendar'))
        ->assertForbidden();
});

test('the change page renders for that user', function () {
    $this->actingAs($this->member)
        ->get(route('password.change'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('auth/ChangePassword', false)
            ->where('email', $this->member->email)
            ->has('passwordRequirements'));
});

test('the user may still sign out', function () {
    $this->actingAs($this->member)
        ->post(route('logout'))
        ->assertRedirect();

    $this->assertGuest();
});

test('choosing a new password clears the requirement and opens the app', function () {
    $this->actingAs($this->member)
        ->put(route('password.change.update'), [
            'password' => 'My-own-password-42',
            'password_confirmation' => 'My-own-password-42',
        ])
        ->assertRedirect(route('app.home'));

    $this->member->refresh();

    expect($this->member->must_change_password)->toBeFalse()
        ->and(Hash::check('My-own-password-42', $this->member->password))->toBeTrue();

    $this->actingAs($this->member)
        ->get(route('app.calendar'))
        ->assertOk();
    $this->get(route('app.home'))->assertRedirect(route('app.calendar'));
});

test('the password handed over cannot be kept', function () {
    $this->actingAs($this->member)
        ->put(route('password.change.update'), [
            'password' => 'Temporary-pass-1',
            'password_confirmation' => 'Temporary-pass-1',
        ])
        ->assertSessionHasErrors(['password' => __('auth.change_password.same_as_temporary')]);

    expect($this->member->refresh()->must_change_password)->toBeTrue();
});

test('a user without the requirement never sees the change page', function () {
    $this->member->forceFill(['must_change_password' => false])->save();

    $this->actingAs($this->member)
        ->get(route('password.change'))
        ->assertRedirect(route('app.home'));

    $this->actingAs($this->member)
        ->get(route('app.calendar'))
        ->assertOk();
    $this->get(route('app.home'))->assertRedirect(route('app.calendar'));
});

test('choosing a new password ends the other sessions of the user', function () {
    config(['session.driver' => 'database']);
    DB::table('sessions')->insert([
        'id' => 'other-session',
        'user_id' => $this->member->id,
        'payload' => '',
        'last_activity' => now()->timestamp,
    ]);

    $this->actingAs($this->member)
        ->put(route('password.change.update'), [
            'password' => 'My-own-password-42',
            'password_confirmation' => 'My-own-password-42',
        ])
        ->assertRedirect(route('app.home'));

    expect(DB::table('sessions')->where('id', 'other-session')->exists())->toBeFalse();
    $this->get(route('app.home'))->assertRedirect(route('app.calendar'));
});
