<?php

declare(strict_types=1);

use App\Models\Account;
use App\Models\User;
use App\Models\Workspace;
use Database\Seeders\PassportSeeder;
use Laravel\Passport\ClientRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

beforeEach(function () {
    config(['trypost.self_hosted' => true]);

    $this->account = Account::factory()->create();
    $this->owner = User::factory()->create(['account_id' => $this->account->id]);
    $this->account->update(['owner_id' => $this->owner->id]);
    $this->workspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->account->id,
    ]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function memberAccountPayload(array $overrides = []): array
{
    return [
        'name' => 'Lan Nguyen',
        'email' => 'Lan@Example.com ',
        'is_admin' => false,
        'requires_approval' => true,
        ...$overrides,
    ];
}

test('an admin creates an account that joins the workspace and must change its password', function () {
    $response = $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload());

    $response->assertCreated()
        ->assertJsonPath('name', 'Lan Nguyen')
        ->assertJsonPath('email', 'lan@example.com');

    $password = $response->json('password');
    expect($password)->toBeString()->toHaveLength(16);

    $created = User::query()->where('email', 'lan@example.com')->firstOrFail();

    expect($created->account_id)->toBe($this->account->id)
        ->and($created->current_workspace_id)->toBe($this->workspace->id)
        ->and($created->must_change_password)->toBeTrue()
        ->and($created->email_verified_at)->not->toBeNull()
        ->and(Hash::check($password, $created->password))->toBeTrue()
        ->and(Account::query()->where('owner_id', $created->id)->exists())->toBeFalse();

    $this->assertDatabaseHas('user_workspace', [
        'user_id' => $created->id,
        'workspace_id' => $this->workspace->id,
        'is_admin' => false,
        'requires_approval' => true,
    ]);
});

test('the created account can sign in with the generated password', function () {
    $password = $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload())
        ->json('password');

    auth()->logout();

    $this->post(route('login.store'), ['email' => 'lan@example.com', 'password' => $password])
        ->assertRedirect();

    $this->assertAuthenticatedAs(User::query()->where('email', 'lan@example.com')->firstOrFail());
});

test('an admin account never needs approval', function () {
    $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload(['is_admin' => true, 'requires_approval' => true]))
        ->assertCreated();

    $this->assertDatabaseHas('user_workspace', [
        'workspace_id' => $this->workspace->id,
        'is_admin' => true,
        'requires_approval' => false,
    ]);
});

test('an email that already has an account is refused', function () {
    User::factory()->create(['email' => 'lan@example.com']);

    $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload())
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => __('settings.members.create_account.email_taken')]);
});

test('a workspace from another account is never joined', function () {
    $otherWorkspace = Workspace::factory()->create();

    $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload(['workspace_ids' => [$otherWorkspace->id]]))
        ->assertCreated();

    $created = User::query()->where('email', 'lan@example.com')->firstOrFail();

    expect($created->workspaces()->pluck('workspaces.id')->all())->toBe([$this->workspace->id]);
});

test('a member who is not an admin cannot create accounts', function () {
    $member = workspaceMember($this->workspace);

    $this->actingAs($member)
        ->postJson(route('app.members.accounts.store'), memberAccountPayload())
        ->assertForbidden();

    $this->assertDatabaseMissing('users', ['email' => 'lan@example.com']);
});

test('an admin resets a member password and the member must change it again', function () {
    $member = workspaceMember($this->workspace, 'member', ['password' => 'old-password-123']);

    $response = $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.reset-password', $member->id));

    $response->assertOk()->assertJsonPath('email', $member->email);

    $member->refresh();

    expect($member->must_change_password)->toBeTrue()
        ->and(Hash::check($response->json('password'), $member->password))->toBeTrue()
        ->and(Hash::check('old-password-123', $member->password))->toBeFalse();
});

test('an admin cannot reset the owner or their own password here', function () {
    $admin = workspaceMember($this->workspace, 'admin');

    $this->actingAs($admin)
        ->postJson(route('app.members.accounts.reset-password', $this->owner->id))
        ->assertForbidden();

    $this->actingAs($admin)
        ->postJson(route('app.members.accounts.reset-password', $admin->id))
        ->assertForbidden();
});

test('a member who is not an admin cannot reset passwords', function () {
    $member = workspaceMember($this->workspace);
    $other = workspaceMember($this->workspace);

    $this->actingAs($member)
        ->postJson(route('app.members.accounts.reset-password', $other->id))
        ->assertForbidden();
});

test('an admin deletes a member account from every workspace of the account', function () {
    $secondWorkspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->account->id,
    ]);
    $secondWorkspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $member = workspaceMember($this->workspace);
    $secondWorkspace->members()->attach($member->id, membershipPivot('member'));

    $this->actingAs($this->owner)
        ->delete(route('app.members.accounts.destroy', $member->id))
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertModelMissing($member);
    $this->assertDatabaseMissing('user_workspace', ['user_id' => $member->id]);
});

test('an admin cannot delete an account that is also in a workspace they do not manage', function () {
    $admin = workspaceMember($this->workspace, 'admin');
    $otherWorkspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->account->id,
    ]);
    $member = workspaceMember($this->workspace);
    $otherWorkspace->members()->attach($member->id, membershipPivot('member'));

    $this->actingAs($admin)
        ->delete(route('app.members.accounts.destroy', $member->id))
        ->assertSessionHasErrors(['member' => __('settings.members.errors.cannot_delete_account')]);

    $this->assertModelExists($member);
});

test('the owner account cannot be deleted from the members page', function () {
    $admin = workspaceMember($this->workspace, 'admin');

    $this->actingAs($admin)
        ->delete(route('app.members.accounts.destroy', $this->owner->id))
        ->assertStatus(Response::HTTP_FORBIDDEN);

    $this->assertModelExists($this->owner);
});

test('an admin cannot reset the password of a member who is also in a workspace they do not manage', function () {
    $admin = workspaceMember($this->workspace, 'admin');
    $otherWorkspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->account->id,
    ]);
    $member = workspaceMember($this->workspace, 'member', ['password' => 'old-password-123']);
    $otherWorkspace->members()->attach($member->id, membershipPivot('member'));

    $this->actingAs($admin)
        ->postJson(route('app.members.accounts.reset-password', $member->id))
        ->assertForbidden()
        ->assertJsonPath('message', __('settings.members.errors.cannot_reset_account'));

    expect(Hash::check('old-password-123', $member->fresh()->password))->toBeTrue();
});

test('only the account owner can reset or delete another admin', function () {
    $admin = workspaceMember($this->workspace, 'admin');
    $otherAdmin = workspaceMember($this->workspace, 'admin', ['password' => 'old-password-123']);

    $this->actingAs($admin)
        ->postJson(route('app.members.accounts.reset-password', $otherAdmin->id))
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('app.members.accounts.destroy', $otherAdmin->id))
        ->assertForbidden();

    expect(Hash::check('old-password-123', $otherAdmin->fresh()->password))->toBeTrue();
    $this->assertModelExists($otherAdmin);

    $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.reset-password', $otherAdmin->id))
        ->assertOk();
});

test('resetting a password revokes the member api keys and mcp grants and ends their sessions', function () {
    $member = workspaceMember($this->workspace, 'member');
    app(PassportSeeder::class)->run(app(ClientRepository::class));
    $personalClientId = DB::table('oauth_clients')->whereJsonContains('grant_types', 'personal_access')->value('id');
    $apiKey = mcpAccessToken($member, $personalClientId, $this->workspace, ['*']);
    $mcp = mcpAccessToken($member, mcpOauthClient('Claude'), $this->workspace);

    config(['session.driver' => 'database']);
    DB::table('sessions')->insert([
        'id' => 'member-session',
        'user_id' => $member->id,
        'payload' => '',
        'last_activity' => now()->timestamp,
    ]);

    $this->actingAs($this->owner)
        ->postJson(route('app.members.accounts.reset-password', $member->id))
        ->assertOk();

    expect($apiKey->fresh()->revoked)->toBeTrue()
        ->and($mcp->fresh()->revoked)->toBeTrue()
        ->and(DB::table('sessions')->where('id', 'member-session')->exists())->toBeFalse();
    $this->assertModelExists($member);
});
