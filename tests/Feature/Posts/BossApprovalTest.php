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
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    config(['trypost.self_hosted' => false]);
    Mail::fake();

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
        'idea_approver_email' => 'boss@example.com',
    ]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->user = $this->user->fresh();
    subscribeAccount($this->user->account);

    $this->channel = SocialAccount::factory()->create([
        'workspace_id' => $this->workspace->id,
        'platform' => Platform::X,
        'posting_schedule' => PostingSchedule::empty()
            ->withTime(0, '09:00')->withTime(1, '09:00')->withTime(2, '09:00')->withTime(3, '09:00')
            ->withTime(4, '09:00')->withTime(5, '09:00')->withTime(6, '09:00'),
    ]);
});

function scheduleAPost(array $overrides = []): Post
{
    return CreatePosts::execute(test()->workspace, test()->user, [
        'status' => PostStatus::Scheduled->value,
        'queue' => QueuePosition::Next->value,
        'content' => 'Hello from the app',
        'media' => [],
        'destinations' => [['social_account_id' => test()->channel->id]],
        ...$overrides,
    ])->first();
}

test('with the approver gate on, even an admin cannot schedule a post without approval', function () {
    $post = scheduleAPost();

    expect($post->status)->toBe(PostStatus::PendingApproval)
        ->and($post->approval_requested_by)->toBe($this->user->id);

    Mail::assertNothingQueued();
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

test('the gate is off when switched off or when there is no approver email', function () {
    $this->workspace->update(['require_boss_approval' => false]);
    expect(scheduleAPost()->status)->toBe(PostStatus::Scheduled);

    $this->workspace->update(['require_boss_approval' => true, 'idea_approver_email' => null]);
    expect(scheduleAPost()->status)->toBe(PostStatus::Scheduled);
});

function bossActing(): User
{
    return workspaceMember(test()->workspace, 'member', ['email' => 'boss@example.com']);
}

test('the approver edits and approves a post in the inbox', function () {
    $post = scheduleAPost();

    $this->actingAs(bossActing())
        ->post(route('app.approvals.posts.decide', [$post, 'approve']), ['content' => 'Hello, edited', 'feedback' => 'Nice one'])
        ->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->status)->toBe(PostStatus::Scheduled)
        ->and($post->content)->toBe('Hello, edited')
        ->and($post->approval_feedback)->toBe('Nice one');
});

test('asking for changes needs feedback and sends the post back to drafts', function () {
    $post = scheduleAPost();
    $boss = bossActing();

    $this->actingAs($boss)->post(route('app.approvals.posts.decide', [$post, 'reject']), ['feedback' => ''])->assertSessionHasErrors('feedback');
    expect($post->fresh()->status)->toBe(PostStatus::PendingApproval);

    $this->actingAs($boss)->post(route('app.approvals.posts.decide', [$post, 'reject']), ['feedback' => 'Change the photo'])->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->status)->toBe(PostStatus::Draft)
        ->and($post->approval_feedback)->toBe('Change the photo');
});

test('staff cannot decide and only see feedback on their own posts', function () {
    $post = scheduleAPost();

    $this->actingAs($this->user)->post(route('app.approvals.posts.decide', [$post, 'approve']))->assertForbidden();

    $this->actingAs(bossActing())->post(route('app.approvals.posts.decide', [$post, 'reject']), ['feedback' => 'Looks good'])->assertSessionHasNoErrors();

    $this->actingAs($this->user)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->where('isApprover', false)->where('items.0.feedback', 'Looks good'));
});

test('nobody but the approver can approve inside the app', function () {
    $post = scheduleAPost();

    expect(fn () => ApprovePost::execute($post, $this->user))->toThrow(ValidationException::class);
    expect($post->fresh()->status)->toBe(PostStatus::PendingApproval);
});

test('the approver can also approve inside the app when they have an account', function () {
    $boss = workspaceMember($this->workspace, 'admin', ['email' => 'boss@example.com']);
    $post = scheduleAPost();

    ApprovePost::execute($post, $boss);

    expect($post->fresh()->status)->toBe(PostStatus::Scheduled);
});

test('a post sent for approval appears on the Create board and follows the decision', function () {
    $post = scheduleAPost();

    $idea = App\Models\Idea::query()->where('approval_post_group_id', $post->post_group_id)->sole();
    expect($idea->approval_status)->toBe(App\Enums\Idea\ApprovalStatus::Pending)
        ->and($idea->body)->toBe('Hello from the app');

    $boss = bossActing();
    $this->actingAs($boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page->has('items', 1)->where('items.0.kind', 'idea'));

    $this->actingAs($boss)->post(route('app.approvals.ideas.decide', [$idea, 'approve']), ['feedback' => 'ok'])->assertSessionHasNoErrors();

    expect($post->fresh()->status)->toBe(PostStatus::Scheduled)
        ->and($idea->fresh()->approval_status)->toBe(App\Enums\Idea\ApprovalStatus::Approved)
        ->and(Post::count())->toBe(1);
});

test('approving the post itself also moves its Create board card', function () {
    $post = scheduleAPost();

    $this->actingAs(bossActing())->post(route('app.approvals.posts.decide', [$post, 'approve']))->assertSessionHasNoErrors();

    expect(App\Models\Idea::query()->where('approval_post_group_id', $post->post_group_id)->sole()->approval_status)
        ->toBe(App\Enums\Idea\ApprovalStatus::Approved);
});

test('rejecting from the card sends the posts back and marks the card', function () {
    $post = scheduleAPost();
    $idea = App\Models\Idea::query()->where('approval_post_group_id', $post->post_group_id)->sole();

    $this->actingAs(bossActing())->post(route('app.approvals.ideas.decide', [$idea, 'reject']), ['feedback' => 'No'])->assertSessionHasNoErrors();

    expect($post->fresh()->status)->toBe(PostStatus::Draft)
        ->and($idea->fresh()->approval_status)->toBe(App\Enums\Idea\ApprovalStatus::Rejected);
});
