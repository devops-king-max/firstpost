<?php

declare(strict_types=1);

use App\Enums\Post\PublishStatus;
use App\Enums\Post\RecurrenceFrequency;
use App\Jobs\PublishToSocialPlatform;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Services\Social\LinkedInPublisher;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Event::fake();
    Mail::fake();
    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->account = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id]);
});

/**
 * @param  array<string, mixed>  $attributes
 */
function duplicateLivePost(SocialAccount $account, string $content, array $attributes = []): Post
{
    return Post::factory()->forAccount($account)->published()->create([
        'user_id' => $account->workspace->user_id,
        'content' => $content,
        ...$attributes,
    ]);
}

function duplicateDuePost(SocialAccount $account, string $content): Post
{
    return Post::factory()->forAccount($account)->scheduled()->create([
        'user_id' => $account->workspace->user_id,
        'content' => $content,
    ]);
}

function expectPublisherCalls(int $times): void
{
    $publisher = Mockery::mock(LinkedInPublisher::class);
    $publisher->shouldReceive('publish')->times($times)->andReturn(['id' => 'post-1', 'url' => 'https://linkedin.com/post/1']);
    app()->instance(LinkedInPublisher::class, $publisher);
}

test('a post whose text is already live on its channel is not sent again', function () {
    duplicateLivePost($this->account, "Mùa Noel thương hiệu nào cũng đỏ.\n\nĐặt lịch ngay &amp; nhận quà");
    $copy = duplicateDuePost($this->account, '<p>Mùa Noel thương hiệu nào cũng đỏ.</p><p>Đặt lịch ngay &amp; nhận quà</p>');
    expectPublisherCalls(0);

    (new PublishToSocialPlatform($copy))->handle();

    $copy->refresh();
    expect($copy->publish_status)->toBe(PublishStatus::Failed)
        ->and($copy->error_message)->toBe(__('posts.errors.already_published'));
});

test('a copy that is still being published blocks the second one', function () {
    duplicateLivePost($this->account, 'Còn 2 ngày đến Noel', ['publish_status' => PublishStatus::Publishing, 'published_at' => null, 'publication_updated_at' => now()]);
    $copy = duplicateDuePost($this->account, 'Còn 2 ngày đến Noel');
    expectPublisherCalls(0);

    (new PublishToSocialPlatform($copy))->handle();

    expect($copy->refresh()->publish_status)->toBe(PublishStatus::Failed);
});

test('the same text still goes out when the first copy cannot block it', function (string $case) {
    $other = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id]);

    match ($case) {
        'another channel' => duplicateLivePost($other, 'Còn 2 ngày đến Noel'),
        'deleted on the network' => duplicateLivePost($this->account, 'Còn 2 ngày đến Noel', ['publish_status' => PublishStatus::Deleted]),
        'failed' => duplicateLivePost($this->account, 'Còn 2 ngày đến Noel', ['publish_status' => PublishStatus::Failed]),
        'published long ago' => duplicateLivePost($this->account, 'Còn 2 ngày đến Noel', ['published_at' => now()->subDays(120), 'publication_updated_at' => now()->subDays(120)]),
        'a different text' => duplicateLivePost($this->account, 'Còn 3 ngày đến Noel'),
    };
    $post = duplicateDuePost($this->account, 'Còn 2 ngày đến Noel');
    expectPublisherCalls(1);

    (new PublishToSocialPlatform($post))->handle();

    expect($post->refresh()->publish_status)->toBe(PublishStatus::Published);
})->with(['another channel', 'deleted on the network', 'failed', 'published long ago', 'a different text']);

test('the next occurrence of a recurring post still goes out', function () {
    $series = ['recurrence_frequency' => RecurrenceFrequency::Week, 'recurrence_interval' => 1, 'recurrence_remaining' => 3];
    duplicateLivePost($this->account, 'Mỗi thứ Hai: mẹo marketing', $series);
    $next = duplicateDuePost($this->account, 'Mỗi thứ Hai: mẹo marketing');
    $next->forceFill($series)->save();
    expectPublisherCalls(1);

    (new PublishToSocialPlatform($next))->handle();

    expect($next->refresh()->publish_status)->toBe(PublishStatus::Published);
});
