<?php

declare(strict_types=1);

use App\Ai\Agents\ContentPlanCaptionWriter;
use App\Console\Commands\ProcessScheduledPosts;
use App\Enums\Idea\ApprovalStatus;
use App\Enums\Idea\GenerationStatus;
use App\Enums\Notification\Type;
use App\Enums\Post\ScheduleMode;
use App\Enums\Post\Status as PostStatus;
use App\Enums\SocialAccount\Platform;
use App\Events\ContentPlan\ContentPlanIdeaImported;
use App\Jobs\ContentPlan\GenerateContentPlanIdea;
use App\Jobs\PublishPost;
use App\Jobs\SendNotification;
use App\Mail\ContentPlanIdeaReady;
use App\Models\ContentPlanSource;
use App\Models\Idea;
use App\Models\IdeaStage;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\PostingSchedule;
use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Laravel\Ai\Image;
use Laravel\Ai\Prompts\AgentPrompt;

beforeEach(function () {
    config(['trypost.self_hosted' => false]);
    Storage::fake(config('filesystems.default'));
    Queue::fake([SendNotification::class, PublishPost::class]);

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
        'idea_approver_email' => 'boss@example.com',
    ]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    subscribeAccount($this->user->account);
    $this->boss = workspaceMember($this->workspace, 'member', ['email' => 'boss@example.com']);

    $this->workspace->ideaStages()->delete();
    $this->stage = IdeaStage::factory()->create(['workspace_id' => $this->workspace->id, 'name' => 'To Do', 'position' => 0]);

    $this->channel = SocialAccount::factory()->facebook()->create([
        'workspace_id' => $this->workspace->id,
        'platform' => Platform::Facebook,
        'timezone' => 'Asia/Ho_Chi_Minh',
        'posting_schedule' => PostingSchedule::empty()
            ->withTime(0, '09:00')->withTime(1, '09:00')->withTime(2, '09:00')->withTime(3, '09:00')
            ->withTime(4, '09:00')->withTime(5, '09:00')->withTime(6, '09:00'),
    ]);
    $this->source = ContentPlanSource::factory()->forAccount($this->channel)->create();

    $this->plannedAt = CarbonImmutable::now()->addDays(3)->startOfHour();
    $this->idea = Idea::factory()->inStage($this->stage)->create([
        'user_id' => $this->user->id,
        'title' => 'Fanpage ready to bring customers?',
        'body' => null,
        'media' => [],
        'content_plan_source_id' => $this->source->id,
        'source_row_key' => 'P06',
        'planned_publish_at' => $this->plannedAt,
        'generation_status' => GenerationStatus::Pending,
        'source_brief' => [
            'pillar' => 'C1 · Expertise',
            'angle' => 'Fanpage audit',
            'hook' => 'Fanpage ready to bring customers?',
            'image_text' => 'IS YOUR FANPAGE READY?',
            'caption_points' => '5 checks for a page that sells',
            'cta' => 'Comment AUDIT for a free check',
            'why_now' => 'Year end',
            'notes' => 'Do not quote prices',
        ],
    ]);

    $this->png = base64_encode(UploadedFile::fake()->image('cover.png', 64, 36)->getContent());
});

function decideContentPlanIdea(Idea $idea, string $decision, array $data = []): TestResponse
{
    return test()->actingAs(test()->boss)->post(route('app.approvals.ideas.decide', [$idea, $decision]), $data);
}

test('an imported idea is written, drawn and sent to the approver inbox with an email', function () {
    ContentPlanCaptionWriter::fake(['Is your Fanpage ready? Here are 5 checks.']);
    Image::fake([$this->png]);

    ContentPlanIdeaImported::dispatch($this->idea);

    $idea = $this->idea->fresh();

    expect($idea->generation_status)->toBe(GenerationStatus::Generated)
        ->and($idea->body)->toBe('Is your Fanpage ready? Here are 5 checks.')
        ->and($idea->media)->toHaveCount(1)
        ->and(data_get($idea->media, '0.type'))->toBe('image')
        ->and($idea->approval_status)->toBe(ApprovalStatus::Pending)
        ->and($idea->approval_channel_ids)->toBe([$this->channel->id])
        ->and($idea->approval_requested_by)->toBe($this->user->id);

    ContentPlanCaptionWriter::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->instructions(), 'Do not quote prices')
        && str_contains($prompt->agent->instructions(), 'Comment AUDIT for a free check'));
    Image::assertGenerated(fn ($prompt): bool => str_contains($prompt->prompt, 'IS YOUR FANPAGE READY?'));

    Queue::assertPushed(SendNotification::class, fn (SendNotification $job): bool => $job->user->is($this->boss)
        && $job->type === Type::Collaboration
        && $job->mailable instanceof ContentPlanIdeaReady
        && $job->mailable->ideaId === $this->idea->id);
    Queue::assertPushed(SendNotification::class, 1);
});

test('a generation that keeps failing marks the idea failed and emails nobody', function () {
    ContentPlanCaptionWriter::fake(fn () => throw new RuntimeException('Gemini is down'));
    Image::fake([$this->png]);

    expect(fn () => GenerateContentPlanIdea::dispatch($this->idea))->toThrow(RuntimeException::class);

    $idea = $this->idea->fresh();

    expect($idea->generation_status)->toBe(GenerationStatus::Failed)
        ->and($idea->generation_error)->toContain('Gemini is down')
        ->and($idea->approval_status)->toBeNull()
        ->and($this->source->fresh()->last_error)->toContain('P06');

    Queue::assertNotPushed(SendNotification::class);
});

test('approving schedules the post at the planned time on the Facebook channel', function () {
    $this->idea->update(['body' => 'Caption', 'generation_status' => GenerationStatus::Generated, 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id]);

    decideContentPlanIdea($this->idea, 'approve')->assertSessionHasNoErrors();

    $post = Post::query()->where('workspace_id', $this->workspace->id)->sole();

    expect($post->social_account_id)->toBe($this->channel->id)
        ->and($post->status)->toBe(PostStatus::Scheduled)
        ->and($post->schedule_mode)->toBe(ScheduleMode::Custom)
        ->and($post->scheduled_at->equalTo($this->plannedAt))->toBeTrue();

    Queue::assertNotPushed(PublishPost::class);
});

test('approving after the planned time keeps the next free slot instead of publishing at once', function () {
    $this->idea->update(['body' => 'Caption', 'planned_publish_at' => now()->addMinutes(2), 'generation_status' => GenerationStatus::Generated, 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id]);

    decideContentPlanIdea($this->idea, 'approve')->assertSessionHasNoErrors();

    $post = Post::query()->where('workspace_id', $this->workspace->id)->sole();

    expect($post->schedule_mode)->toBe(ScheduleMode::Queue)
        ->and($post->status)->toBe(PostStatus::Scheduled)
        ->and($post->scheduled_at->isAfter(now()->addMinutes(2)))->toBeTrue();

    Queue::assertNotPushed(PublishPost::class);
});

test('the inbox carries the planned time and says when it has passed', function () {
    $this->idea->update(['body' => 'Caption', 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id, 'approval_requested_at' => now()]);

    $this->actingAs($this->boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page
            ->component('approvals/Index')
            ->where('items.0.planned_publish_at', $this->plannedAt->toIso8601String())
            ->where('items.0.planned_time_passed', false));

    $passed = now()->subHour()->startOfSecond();
    $this->idea->update(['planned_publish_at' => $passed]);

    $this->actingAs($this->boss)->get(route('app.approvals.index'))
        ->assertInertia(fn ($page) => $page
            ->where('items.0.planned_publish_at', $passed->toIso8601String())
            ->where('items.0.planned_time_passed', true));
});

test('rejecting with feedback writes the idea again with that feedback and asks again', function () {
    ContentPlanCaptionWriter::fake(['A new caption without prices.']);
    Image::fake([$this->png]);
    $this->idea->update(['body' => 'Old caption', 'generation_status' => GenerationStatus::Generated, 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id]);

    decideContentPlanIdea($this->idea, 'reject', ['feedback' => 'Make the CTA shorter'])->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();

    expect($idea->regeneration_count)->toBe(1)
        ->and($idea->body)->toBe('A new caption without prices.')
        ->and($idea->generation_status)->toBe(GenerationStatus::Generated)
        ->and($idea->approval_status)->toBe(ApprovalStatus::Pending)
        ->and($idea->approval_feedback)->toBeNull();

    ContentPlanCaptionWriter::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->instructions(), 'Make the CTA shorter')
        && str_contains($prompt->agent->instructions(), 'Old caption'));
});

test('after the last allowed regeneration a rejection stays rejected for a person', function () {
    ContentPlanCaptionWriter::fake(['Never used']);
    Image::fake([$this->png]);
    $this->idea->update(['body' => 'Caption', 'regeneration_count' => 3, 'generation_status' => GenerationStatus::Generated, 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id]);

    decideContentPlanIdea($this->idea, 'reject', ['feedback' => 'Still not right'])->assertSessionHasNoErrors();

    $idea = $this->idea->fresh();

    expect($idea->approval_status)->toBe(ApprovalStatus::Rejected)
        ->and($idea->regeneration_count)->toBe(3)
        ->and($idea->body)->toBe('Caption');

    ContentPlanCaptionWriter::assertNeverPrompted();
});

test('the approved post is dispatched for publishing at its planned time', function () {
    $this->idea->update(['body' => 'Caption', 'generation_status' => GenerationStatus::Generated, 'approval_status' => ApprovalStatus::Pending, 'approval_channel_ids' => [$this->channel->id], 'approval_requested_by' => $this->user->id]);
    decideContentPlanIdea($this->idea, 'approve')->assertSessionHasNoErrors();
    $post = Post::query()->where('workspace_id', $this->workspace->id)->sole();

    $this->artisan(ProcessScheduledPosts::class)->assertSuccessful();
    Queue::assertNotPushed(PublishPost::class);

    $this->travelTo($this->plannedAt->addMinute());
    $this->artisan(ProcessScheduledPosts::class)->assertSuccessful();

    Queue::assertPushed(PublishPost::class, fn (PublishPost $job): bool => $job->post->id === $post->id);
});

test('content-plan:generate queues pending and failed ideas only', function () {
    Queue::fake([GenerateContentPlanIdea::class]);
    $failed = Idea::factory()->inStage($this->stage)->create(['content_plan_source_id' => $this->source->id, 'source_row_key' => 'P07', 'generation_status' => GenerationStatus::Failed]);
    Idea::factory()->inStage($this->stage)->create(['content_plan_source_id' => $this->source->id, 'source_row_key' => 'P08', 'generation_status' => GenerationStatus::Generated]);

    $this->artisan('content-plan:generate', ['--source' => $this->source->id])
        ->expectsOutputToContain('2 content plan idea(s) queued')
        ->assertSuccessful();

    Queue::assertPushed(GenerateContentPlanIdea::class, fn (GenerateContentPlanIdea $job): bool => $job->idea->is($this->idea));
    Queue::assertPushed(GenerateContentPlanIdea::class, fn (GenerateContentPlanIdea $job): bool => $job->idea->is($failed));
    Queue::assertPushed(GenerateContentPlanIdea::class, 2);
});
