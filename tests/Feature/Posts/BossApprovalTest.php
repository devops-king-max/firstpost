<?php

declare(strict_types=1);

use App\Actions\Post\Approval\ApprovePost;
use App\Actions\Post\CreatePosts;
use App\Enums\Post\QueuePosition;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Platform;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\PostingSchedule;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config(['trypost.self_hosted' => false]);
    Mail::fake();

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
    ]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    subscribeAccount($this->user->account);
    $this->boss = makeApprover($this->workspace, workspaceMember($this->workspace, 'member', ['email' => 'boss@example.com']));
    $this->user = $this->user->fresh();
    $this->writer = workspaceMember($this->workspace, 'approval');

    $this->channel = SocialAccount::factory()->create([
        'workspace_id' => $this->workspace->id,
        'platform' => Platform::X,
        'posting_schedule' => PostingSchedule::empty()
            ->withTime(0, '09:00')->withTime(1, '09:00')->withTime(2, '09:00')->withTime(3, '09:00')
            ->withTime(4, '09:00')->withTime(5, '09:00')->withTime(6, '09:00'),
    ]);
});

function scheduleAPost(array $overrides = [], ?User $author = null): Post
{
    return CreatePosts::execute(test()->workspace, $author ?? test()->writer, [
        'status' => PostStatus::Scheduled->value,
        'queue' => QueuePosition::Next->value,
        'content' => 'Hello from the app',
        'media' => [],
        'destinations' => [['social_account_id' => test()->channel->id]],
        ...$overrides,
    ])->first();
}

test('a post of a member who needs approval waits for the boss', function () {
    $post = scheduleAPost();

    expect($post->status)->toBe(PostStatus::PendingApproval)
        ->and($post->approval_requested_by)->toBe($this->writer->id);

    $this->actingAs($this->boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->where('isApprover', true)->where('items.0.can_decide', true));
});

test('the boss and members who publish directly are never held', function () {
    expect(scheduleAPost(author: $this->boss)->status)->toBe(PostStatus::Scheduled)
        ->and(scheduleAPost(author: $this->user)->status)->toBe(PostStatus::Scheduled);
});

test('workspace settings no longer take an approver', function () {
    $this->actingAs($this->user)
        ->put(route('app.workspace.settings.update'), ['name' => 'Team', 'idea_approver_email' => 'other@example.com', 'require_boss_approval' => '1'])
        ->assertSessionHasNoErrors();

    expect($this->workspace->fresh()->name)->toBe('Team')
        ->and($this->workspace->fresh()->idea_approver_email)->toBeNull()
        ->and($this->workspace->fresh()->isApprover($this->boss))->toBeTrue();
});

test('publishing right away is held for approval too', function () {
    $post = scheduleAPost(['status' => PostStatus::Publishing->value, 'queue' => null]);

    expect($post->status)->toBe(PostStatus::PendingApproval);
});

test('drafts need no approval', function () {
    $post = scheduleAPost(['status' => PostStatus::Draft->value, 'queue' => null]);

    expect($post->status)->toBe(PostStatus::Draft);
    Mail::assertNothingQueued();
});

test('the approver edits and approves a post in the inbox', function () {
    $post = scheduleAPost();

    $this->actingAs($this->boss)
        ->post(route('app.approvals.posts.decide', [$post, 'approve']), ['content' => 'Hello, edited', 'feedback' => 'Nice one'])
        ->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->status)->toBe(PostStatus::Scheduled)
        ->and($post->content)->toBe('Hello, edited')
        ->and($post->approval_feedback)->toBe('Nice one');
});

test('asking for changes needs feedback and sends the post back to drafts', function () {
    $post = scheduleAPost();
    $boss = $this->boss;

    $this->actingAs($boss)->post(route('app.approvals.posts.decide', [$post, 'reject']), ['feedback' => ''])->assertSessionHasErrors('feedback');
    expect($post->fresh()->status)->toBe(PostStatus::PendingApproval);

    $this->actingAs($boss)->post(route('app.approvals.posts.decide', [$post, 'reject']), ['feedback' => 'Change the photo'])->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->status)->toBe(PostStatus::Draft)
        ->and($post->approval_feedback)->toBe('Change the photo');
});

test('staff cannot decide and only see feedback on their own posts', function () {
    $post = scheduleAPost();

    $this->actingAs($this->writer)->post(route('app.approvals.posts.decide', [$post, 'approve']))->assertForbidden();

    $post->update(['approval_feedback' => 'Looks good']);

    $this->actingAs($this->writer)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->where('isApprover', false)->where('items.0.feedback', 'Looks good'));
});

test('the boss can also approve outside the inbox', function () {
    $post = scheduleAPost();

    ApprovePost::execute($post, $this->boss);

    expect($post->fresh()->status)->toBe(PostStatus::Scheduled);
});
