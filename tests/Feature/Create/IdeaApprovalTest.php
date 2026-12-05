<?php

declare(strict_types=1);

use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Platform;
use App\Models\Idea;
use App\Models\IdeaStage;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\PostingSchedule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;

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

    $this->workspace->ideaStages()->delete();
    $this->todo = IdeaStage::factory()->create(['workspace_id' => $this->workspace->id, 'name' => 'To Do', 'position' => 0]);
    $this->inProgress = IdeaStage::factory()->create(['workspace_id' => $this->workspace->id, 'name' => 'In Progress', 'position' => 1]);
    $this->done = IdeaStage::factory()->create(['workspace_id' => $this->workspace->id, 'name' => 'Done', 'position' => 2]);

    $this->channel = SocialAccount::factory()->create([
        'workspace_id' => $this->workspace->id,
        'platform' => Platform::X,
        'posting_schedule' => PostingSchedule::empty()
            ->withTime(0, '09:00')->withTime(1, '09:00')->withTime(2, '09:00')->withTime(3, '09:00')
            ->withTime(4, '09:00')->withTime(5, '09:00')->withTime(6, '09:00'),
    ]);

    $this->idea = Idea::factory()->inStage($this->inProgress)->create([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->user->id,
        'title' => 'Launch post',
        'body' => 'Our new product is live!',
        'media' => [],
    ]);
});

function sendIdeaForApproval(array $channelIds): TestResponse
{
    return test()->actingAs(test()->user)
        ->from(route('app.create.ideas.index'))
        ->post(route('app.create.ideas.approval.store', test()->idea), ['channel_ids' => $channelIds]);
}

function decideIdea(Idea $idea, string $decision, array $data = []): TestResponse
{
    $boss = User::query()->where('email', 'boss@example.com')->first()
        ?? workspaceMember(test()->workspace, 'member', ['email' => 'boss@example.com']);

    return test()->actingAs($boss)->post(route('app.approvals.ideas.decide', [$idea, $decision]), $data);
}

test('sending an idea for approval marks it pending in the approver inbox', function () {
    sendIdeaForApproval([$this->channel->id])->assertRedirect()->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();
    expect($idea->approval_status)->toBe(ApprovalStatus::Pending)
        ->and($idea->approval_channel_ids)->toBe([$this->channel->id])
        ->and($idea->approval_requested_by)->toBe($this->user->id);

    Mail::assertNothingQueued();
});

test('sending fails without an approver email', function () {
    $this->workspace->update(['idea_approver_email' => null]);

    sendIdeaForApproval([$this->channel->id])->assertSessionHasErrors('approver');

    expect($this->idea->fresh()->approval_status)->toBeNull();
    Mail::assertNothingQueued();
});

test('sending fails for a channel without a posting schedule', function () {
    $unscheduled = SocialAccount::factory()->create(['workspace_id' => $this->workspace->id, 'platform' => Platform::X]);

    sendIdeaForApproval([$unscheduled->id])->assertSessionHasErrors('channel_ids');

    Mail::assertNothingQueued();
});

test('sending fails for a channel of another workspace', function () {
    $foreign = SocialAccount::factory()->create(['platform' => Platform::X]);

    sendIdeaForApproval([$foreign->id])->assertSessionHasErrors('channel_ids');
});

test('approving in the inbox queues the post on the schedule and moves the idea to Done', function () {
    sendIdeaForApproval([$this->channel->id]);
    expect(Post::count())->toBe(0);

    decideIdea($this->idea, 'approve')->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();
    expect($idea->approval_status)->toBe(ApprovalStatus::Approved)
        ->and($idea->idea_stage_id)->toBe($this->done->id)
        ->and($idea->approval_post_group_id)->not->toBeNull();

    $post = Post::sole();
    expect($post->status)->toBe(PostStatus::Scheduled)
        ->and($post->schedule_mode)->toBe(ScheduleMode::Queue)
        ->and($post->social_account_id)->toBe($this->channel->id)
        ->and($post->content)->toBe('Our new product is live!')
        ->and($post->scheduled_at)->not->toBeNull()
        ->and($post->scheduled_at->isFuture())->toBeTrue()
        ->and($post->post_group_id)->toBe($idea->approval_post_group_id);
});

test('approving twice creates only one post', function () {
    sendIdeaForApproval([$this->channel->id]);

    decideIdea($this->idea, 'approve')->assertSessionHasNoErrors();
    decideIdea($this->idea, 'approve')->assertSessionHasErrors('idea');

    expect(Post::count())->toBe(1);
});

test('rejecting marks the idea rejected without creating a post', function () {
    sendIdeaForApproval([$this->channel->id]);

    decideIdea($this->idea, 'reject', ['feedback' => 'Add the price please'])->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();
    expect($idea->approval_status)->toBe(ApprovalStatus::Rejected)
        ->and($idea->approval_feedback)->toBe('Add the price please')
        ->and($idea->approval_edited)->toBeFalse()
        ->and($idea->idea_stage_id)->toBe($this->inProgress->id)
        ->and(Post::count())->toBe(0);
});

test('the approver email is saved from workspace settings', function () {
    $this->actingAs($this->user)
        ->put(route('app.workspace.settings.update'), ['name' => 'Team', 'idea_approver_email' => 'sep@gmail.com'])
        ->assertSessionHasNoErrors();

    expect($this->workspace->fresh()->idea_approver_email)->toBe('sep@gmail.com');

    $this->actingAs($this->user)
        ->put(route('app.workspace.settings.update'), ['name' => 'Team', 'idea_approver_email' => 'not-an-email'])
        ->assertSessionHasErrors('idea_approver_email');
});

test('the ideas page exposes approval context and card status', function () {
    $this->idea->update(['approval_status' => ApprovalStatus::Pending]);

    $this->actingAs($this->user)
        ->get(route('app.create.ideas.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('approval.approver_email', 'boss@example.com')
            ->where('approval.in_progress_stage_id', $this->inProgress->id)
            ->where('approval.done_stage_id', $this->done->id)
            ->where('approval.channels.0.id', $this->channel->id)
            ->where('approval.channels.0.has_schedule', true)
        );
});

test('sending back for changes requires feedback', function () {
    sendIdeaForApproval([$this->channel->id]);

    decideIdea($this->idea, 'reject', ['feedback' => ''])->assertSessionHasErrors('feedback');

    expect($this->idea->fresh()->approval_status)->toBe(ApprovalStatus::Pending);
});

test('the approver can edit the text and the edited text is what gets scheduled', function () {
    sendIdeaForApproval([$this->channel->id]);

    decideIdea($this->idea, 'approve', [
        'title' => 'Launch post',
        'body' => 'Our new product is live! Only 199k.',
        'feedback' => 'Added the price.',
    ])->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();
    expect($idea->approval_status)->toBe(ApprovalStatus::Approved)
        ->and($idea->body)->toBe('Our new product is live! Only 199k.')
        ->and($idea->approval_edited)->toBeTrue()
        ->and($idea->approval_feedback)->toBe('Added the price.')
        ->and(Post::sole()->content)->toBe('Our new product is live! Only 199k.');
});

test('submitting the unchanged text does not flag the idea as edited', function () {
    sendIdeaForApproval([$this->channel->id]);

    decideIdea($this->idea, 'approve', [
        'title' => 'Launch post',
        'body' => "Our new product is live!\r\n",
    ])->assertSessionHasNoErrors();

    expect($this->idea->fresh()->approval_edited)->toBeFalse();
});

test('the requester sees the decision and feedback in their own inbox, read-only', function () {
    sendIdeaForApproval([$this->channel->id]);
    decideIdea($this->idea, 'reject', ['feedback' => 'Use a brighter photo'])->assertSessionHasNoErrors();

    $this->actingAs($this->user)->get(route('app.approvals.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('isApprover', false)
            ->where('items.0.status', 'rejected')
            ->where('items.0.feedback', 'Use a brighter photo'));

    $this->actingAs($this->user)
        ->post(route('app.approvals.ideas.decide', [$this->idea, 'approve']))
        ->assertForbidden();
});

test('sending again clears the previous feedback', function () {
    sendIdeaForApproval([$this->channel->id]);
    decideIdea($this->idea, 'reject', ['feedback' => 'Shorter please'])->assertSessionHasNoErrors();

    $this->travel(5)->seconds();
    sendIdeaForApproval([$this->channel->id])->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();
    expect($idea->approval_status)->toBe(ApprovalStatus::Pending)
        ->and($idea->approval_feedback)->toBeNull()
        ->and($idea->approval_edited)->toBeFalse();
});
