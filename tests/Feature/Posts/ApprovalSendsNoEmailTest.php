<?php

declare(strict_types=1);

use App\Actions\Post\Approval\ApprovePost;
use App\Actions\Post\Approval\RejectPost;
use App\Actions\Post\CreatePosts;
use App\Actions\Post\UpdatePost;
use App\Enums\PostPlatform\ContentType;
use App\Jobs\SendNotification;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\PostingSchedule;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Queue::fake();
    $this->travelTo(CarbonImmutable::parse('2026-10-05 08:00', 'UTC'));

    $this->owner = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['account_id' => $this->owner->account_id, 'user_id' => $this->owner->id]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
    $this->publisher = workspaceMember($this->workspace, 'member');
    $this->requester = workspaceMember($this->workspace, 'approval');

    $schedule = PostingSchedule::empty()->withTime(1, '09:00')->withTime(3, '09:00');
    $this->linkedin = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id, 'timezone' => 'UTC', 'posting_schedule' => $schedule]);
});

/**
 * @return array<string, mixed>
 */
function approvalRequestPayload(SocialAccount $channel): array
{
    return [
        'status' => 'scheduled',
        'queue' => 'next',
        'content' => 'Launch post',
        'media' => [],
        'destinations' => [
            ['social_account_id' => $channel->id, 'content_type' => ContentType::LinkedInPost->value, 'meta' => []],
        ],
    ];
}

test('asking for approval sends no email, the request waits in the Approvals page', function () {
    $posts = CreatePosts::execute($this->workspace, $this->requester, approvalRequestPayload($this->linkedin));

    expect($posts->first()->status->value)->toBe('pending_approval');
    Queue::assertNotPushed(SendNotification::class);
});

test('editing a scheduled post into pending sends no email', function () {
    $post = CreatePosts::execute($this->workspace, $this->publisher, approvalRequestPayload($this->linkedin))->first();

    UpdatePost::execute($this->workspace, $post, ['status' => 'scheduled', 'queue' => 'next', 'content' => 'Edit'], $this->requester);

    expect($post->refresh()->status->value)->toBe('pending_approval');
    Queue::assertNotPushed(SendNotification::class);
});

test('approving and rejecting send no email to the requester', function () {
    $approved = CreatePosts::execute($this->workspace, $this->requester, approvalRequestPayload($this->linkedin))->first();
    $rejected = CreatePosts::execute($this->workspace, $this->requester, approvalRequestPayload($this->linkedin))->first();

    ApprovePost::execute($approved, $this->owner);
    RejectPost::execute($rejected, $this->owner);

    expect($rejected->refresh()->status->value)->toBe('draft');
    Queue::assertNotPushed(SendNotification::class);
});
