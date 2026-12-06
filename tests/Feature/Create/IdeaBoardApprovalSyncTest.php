<?php

declare(strict_types=1);

use App\Actions\Post\Approval\ApprovePost;
use App\Actions\Post\Approval\RejectPost;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Platform;
use App\Mcp\Servers\TryPostServer;
use App\Mcp\Tools\Idea\RequestIdeaApprovalTool;
use App\Mcp\Tools\Post\CreatePostTool;
use App\Models\Idea;
use App\Models\IdeaStage;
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

    $this->boss = workspaceMember($this->workspace, 'member', ['email' => 'boss@example.com']);
});

function pendingPostFromMcp(): Post
{
    return Post::factory()->forAccount(test()->channel)->pendingApproval()->create([
        'workspace_id' => test()->workspace->id,
        'user_id' => test()->user->id,
        'social_account_id' => test()->channel->id,
        'content' => 'Post written through MCP',
        'approval_requested_by' => test()->user->id,
        'approval_requested_at' => now(),
    ]);
}

test('sending an idea for approval from To Do moves it to In Progress', function () {
    $idea = Idea::factory()->inStage($this->todo)->create(['workspace_id' => $this->workspace->id, 'user_id' => $this->user->id, 'body' => 'Ready to review']);

    $this->actingAs($this->user)
        ->from(route('app.create.ideas.index'))
        ->post(route('app.create.ideas.approval.store', $idea), ['channel_ids' => [$this->channel->id]])
        ->assertSessionHasNoErrors();

    expect($idea->fresh())
        ->approval_status->toBe(ApprovalStatus::Pending)
        ->idea_stage_id->toBe($this->inProgress->id);
});

test('rejecting an idea sends it back to In Progress even when it sits elsewhere', function () {
    $idea = Idea::factory()->inStage($this->todo)->create([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->user->id,
        'body' => 'Needs work',
        'approval_status' => ApprovalStatus::Pending,
        'approval_channel_ids' => [$this->channel->id],
        'approval_requested_by' => $this->user->id,
        'approval_requested_at' => now(),
    ]);

    $this->actingAs($this->boss)
        ->post(route('app.approvals.ideas.decide', [$idea, 'reject']), ['feedback' => 'Add the price'])
        ->assertSessionHasNoErrors();

    expect($idea->fresh())
        ->approval_status->toBe(ApprovalStatus::Rejected)
        ->idea_stage_id->toBe($this->inProgress->id);
});

test('a post that waits for approval gets a linked idea in In Progress', function () {
    $post = pendingPostFromMcp();

    $idea = Idea::query()->where('source_post_id', $post->id)->sole();

    expect($idea)
        ->idea_stage_id->toBe($this->inProgress->id)
        ->approval_status->toBe(ApprovalStatus::Pending)
        ->body->toBe('Post written through MCP')
        ->approval_requested_by->toBe($this->user->id)
        ->approval_channel_ids->toBe([$this->channel->id]);
});

test('saving the pending post again does not duplicate its idea', function () {
    $post = pendingPostFromMcp();

    $post->update(['content' => 'Edited while pending']);

    expect(Idea::query()->where('source_post_id', $post->id)->count())->toBe(1)
        ->and(Idea::query()->where('source_post_id', $post->id)->sole()->body)->toBe('Edited while pending');
});

test('approving the post moves its linked idea to Done', function () {
    $post = pendingPostFromMcp();

    ApprovePost::execute($post, $this->boss, ['publish_now' => true]);

    $idea = Idea::query()->where('source_post_id', $post->id)->sole();
    expect($idea)
        ->approval_status->toBe(ApprovalStatus::Approved)
        ->idea_stage_id->toBe($this->done->id)
        ->approval_post_group_id->toBe($post->fresh()->post_group_id);
});

test('rejecting the post sends its linked idea back to In Progress with the feedback', function () {
    $post = pendingPostFromMcp();
    $post->update(['approval_feedback' => 'Shorter please']);

    RejectPost::execute($post->fresh(), $this->boss);

    $idea = Idea::query()->where('source_post_id', $post->id)->sole();
    expect($idea)
        ->approval_status->toBe(ApprovalStatus::Rejected)
        ->idea_stage_id->toBe($this->inProgress->id)
        ->approval_feedback->toBe('Shorter please');
});

test('deleting the post removes its linked idea', function () {
    $post = pendingPostFromMcp();

    $post->delete();

    expect(Idea::query()->where('source_post_id', $post->id)->exists())->toBeFalse();
});

test('a linked idea is not listed twice in the approval inbox', function () {
    $post = pendingPostFromMcp();

    $this->actingAs($this->boss)
        ->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page
            ->has('items', 1)
            ->where('items.0.key', "post-{$post->id}")
        );
});

test('the approver cannot approve a linked idea as an idea', function () {
    $post = pendingPostFromMcp();
    $idea = Idea::query()->where('source_post_id', $post->id)->sole();

    $this->actingAs($this->boss)
        ->post(route('app.approvals.ideas.decide', [$idea, 'approve']))
        ->assertNotFound();

    expect(Post::query()->where('workspace_id', $this->workspace->id)->count())->toBe(1)
        ->and($post->fresh()->status)->toBe(PostStatus::PendingApproval);
});

test('a post scheduled through the MCP create tool shows up in In Progress while it waits', function () {
    TryPostServer::actingAs($this->user)->tool(CreatePostTool::class, [
        'content' => 'Scheduled by an agent',
        'status' => 'scheduled',
        'scheduled_at' => now()->addDays(2)->toIso8601String(),
        'social_account_id' => $this->channel->id,
        'content_type' => 'x_post',
    ])->assertOk();

    $post = Post::query()->where('content', 'Scheduled by an agent')->sole();

    expect($post->status)->toBe(PostStatus::PendingApproval)
        ->and(Idea::query()->where('source_post_id', $post->id)->sole())
        ->idea_stage_id->toBe($this->inProgress->id)
        ->approval_status->toBe(ApprovalStatus::Pending);
});

test('requesting approval through the MCP tool moves the idea to In Progress', function () {
    $idea = Idea::factory()->inStage($this->todo)->create(['workspace_id' => $this->workspace->id, 'user_id' => $this->user->id, 'body' => 'From an agent']);

    TryPostServer::actingAs($this->user)
        ->tool(RequestIdeaApprovalTool::class, ['idea_id' => $idea->id, 'channel_ids' => [$this->channel->id]])
        ->assertOk();

    expect($idea->fresh())
        ->approval_status->toBe(ApprovalStatus::Pending)
        ->idea_stage_id->toBe($this->inProgress->id);
});
