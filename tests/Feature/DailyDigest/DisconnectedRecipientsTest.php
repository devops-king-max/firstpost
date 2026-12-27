<?php

declare(strict_types=1);

use App\Exceptions\TokenExpiredException;
use App\Jobs\Analytics\BootstrapAccountAnalytics;
use App\Jobs\Analytics\CollectAccountDailySnapshot;
use App\Jobs\VerifyWorkspaceConnections;
use App\Mail\AccountDisconnected;
use App\Mail\WorkspaceConnectionsDisconnected;
use App\Models\NotificationPreference;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Services\Social\ConnectionVerifier;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Queue::fake([BootstrapAccountAnalytics::class, CollectAccountDailySnapshot::class]);
    Mail::fake();

    $this->owner = User::factory()->create(['email' => 'owner@example.com']);
    $this->workspace = Workspace::factory()->create([
        'user_id' => $this->owner->id,
        'account_id' => $this->owner->account_id,
    ]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->boss = makeApprover($this->workspace, workspaceMember($this->workspace, 'admin', ['email' => 'boss@example.com']));
    workspaceMember($this->workspace, 'member', ['email' => 'writer@example.com']);
    $this->account = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id]);

    $verifier = mock(ConnectionVerifier::class);
    $verifier->shouldReceive('verify')->andThrow(new TokenExpiredException('Token expired'));
    app()->instance(ConnectionVerifier::class, $verifier);
});

dataset('disconnect paths', [
    'the workspace sweep' => [fn () => VerifyWorkspaceConnections::dispatch(test()->workspace), WorkspaceConnectionsDisconnected::class],
    'one expired token' => [fn () => test()->account->markAsTokenExpired('rejected'), AccountDisconnected::class],
]);

test('the disconnected email reaches owner and approver once each', function (Closure $disconnect, string $mailable) {
    $disconnect();

    expect(Mail::queued($mailable)->flatMap(fn ($mail) => array_column($mail->to, 'address'))->sort()->values()->all())
        ->toBe(['boss@example.com', 'owner@example.com']);
})->with('disconnect paths');

test('an owner who is also the approver gets it once', function (Closure $disconnect, string $mailable) {
    makeApprover($this->workspace, $this->owner);

    $disconnect();

    expect(Mail::queued($mailable))->toHaveCount(1)
        ->and(Mail::queued($mailable)->first()->hasTo('owner@example.com'))->toBeTrue();
})->with('disconnect paths');

test('each recipient preference is respected', function (Closure $disconnect, string $mailable) {
    NotificationPreference::factory()->create(['user_id' => $this->owner->id, 'account_disconnected' => false]);

    $disconnect();

    expect(Mail::queued($mailable))->toHaveCount(1)
        ->and(Mail::queued($mailable)->first()->hasTo('boss@example.com'))->toBeTrue();
})->with('disconnect paths');

test('a recipient who cannot manage accounts is told who must reconnect, with no button', function (Closure $disconnect, string $mailable) {
    $this->workspace->members()->updateExistingPivot($this->owner->id, ['is_admin' => false]);

    $disconnect();

    $member = Mail::queued($mailable)->first(fn ($mail) => $mail->hasTo('owner@example.com'));
    $boss = Mail::queued($mailable)->first(fn ($mail) => $mail->hasTo('boss@example.com'));
    $line = __('mail.account_disconnected.ask_admin', ['account' => $this->account->fresh()->accountDisplayName()]);
    $link = route('app.workspace-links.show', [$this->workspace->id, 'channels']);

    $member->assertSeeInHtml($line);
    $member->assertDontSeeInHtml($link);
    $member->assertDontSeeInHtml(__('mail.account_disconnected.reason_revoked'));
    $member->assertDontSeeInHtml(__('mail.workspace_connections_disconnected.reason_revoked'));
    $member->assertDontSeeInHtml(__('mail.account_disconnected.reconnect_cta'));
    $boss->assertSeeInHtml($link);
    $boss->assertDontSeeInHtml($line);
})->with('disconnect paths');
