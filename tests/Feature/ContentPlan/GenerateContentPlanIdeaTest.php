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
use App\Exceptions\ContentPlan\ContentPlanImageException;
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
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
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
    $this->jpeg = base64_encode(UploadedFile::fake()->image('cover.jpg', 64, 36)->getContent());

    config([
        'trypost.content_plan.cloudflare.account_id' => 'account-1',
        'trypost.content_plan.cloudflare.token' => 'cloudflare-secret-token',
        'ai.providers.cloudflare.key' => 'cloudflare-secret-token',
        'ai.providers.cloudflare.url' => config('trypost.content_plan.cloudflare.api').'/client/v4/accounts/account-1/ai/v1',
    ]);
});

function cloudflareImageUrl(): string
{
    return config('trypost.content_plan.cloudflare.api').'/client/v4/accounts/account-1/ai/run/@cf/black-forest-labs/flux-1-schnell';
}

function cloudflareChatUrl(): string
{
    return config('ai.providers.cloudflare.url').'/chat/completions';
}

/**
 * @param  array<string, mixed>  $responses
 */
function fakeCloudflare(array $responses = []): void
{
    Http::fake([
        cloudflareImageUrl() => Http::response(['result' => ['image' => test()->jpeg], 'success' => true, 'errors' => [], 'messages' => []]),
        ...$responses,
    ]);
}

function decideContentPlanIdea(Idea $idea, string $decision, array $data = []): TestResponse
{
    return test()->actingAs(test()->boss)->post(route('app.approvals.ideas.decide', [$idea, $decision]), $data);
}

test('an imported idea is written, drawn and sent to the approver inbox with an email', function () {
    ContentPlanCaptionWriter::fake(['Is your Fanpage ready? Here are 5 checks.']);
    fakeCloudflare();

    ContentPlanIdeaImported::dispatch($this->idea);

    $idea = $this->idea->fresh();

    expect($idea->generation_status)->toBe(GenerationStatus::Generated)
        ->and($idea->body)->toBe('Is your Fanpage ready? Here are 5 checks.')
        ->and($idea->media)->toHaveCount(1)
        ->and(data_get($idea->media, '0.type'))->toBe('image')
        ->and(data_get($idea->media, '0.mime_type'))->toBe('image/jpeg')
        ->and($idea->approval_status)->toBe(ApprovalStatus::Pending)
        ->and($idea->approval_channel_ids)->toBe([$this->channel->id])
        ->and($idea->approval_requested_by)->toBe($this->user->id);

    ContentPlanCaptionWriter::assertPrompted(fn (AgentPrompt $prompt): bool => str_contains($prompt->agent->instructions(), 'Do not quote prices')
        && str_contains($prompt->agent->instructions(), 'Comment AUDIT for a free check'));
    Http::assertSent(fn (Request $request): bool => $request->url() === cloudflareImageUrl()
        && $request->hasHeader('Authorization', 'Bearer cloudflare-secret-token')
        && str_contains((string) $request['prompt'], 'IS YOUR FANPAGE READY?')
        && $request['steps'] === 4);

    Queue::assertPushed(SendNotification::class, fn (SendNotification $job): bool => $job->user->is($this->boss)
        && $job->type === Type::Collaboration
        && $job->mailable instanceof ContentPlanIdeaReady
        && $job->mailable->ideaId === $this->idea->id);
    Queue::assertPushed(SendNotification::class, 1);
});

test('a generation that keeps failing marks the idea failed and emails nobody', function () {
    ContentPlanCaptionWriter::fake(fn () => throw new RuntimeException('Gemini is down'));
    fakeCloudflare();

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
    fakeCloudflare();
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
    fakeCloudflare();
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

test('an image the provider will not hand back fails the job without leaking the token', function (array $answer, int $status, string $reason) {
    ContentPlanCaptionWriter::fake(['Caption']);
    Http::fake([cloudflareImageUrl() => Http::response($answer, $status)]);

    expect(fn () => GenerateContentPlanIdea::dispatch($this->idea))->toThrow(ContentPlanImageException::class);

    $idea = $this->idea->fresh();

    expect($idea->generation_status)->toBe(GenerationStatus::Failed)
        ->and($idea->generation_error)->toContain($reason)
        ->and($idea->generation_error)->not->toContain('cloudflare-secret-token')
        ->and($idea->media)->toBe([])
        ->and($idea->approval_status)->toBeNull();

    Queue::assertNotPushed(SendNotification::class);
})->with([
    'an error answer' => [['success' => false, 'errors' => [['code' => 7003, 'message' => 'No route for that URI']], 'result' => null], 400, '7003: No route for that URI'],
    'a gateway error without the envelope' => [['error' => 'Bad Gateway'], 502, 'refused the image (502)'],
    'success false on a 200' => [['success' => false, 'errors' => [['code' => 5006, 'message' => 'Capacity']], 'result' => null], 200, '5006: Capacity'],
    'no image' => [['success' => true, 'errors' => [], 'result' => []], 200, 'without a readable image'],
    'data that is not base64' => [['success' => true, 'errors' => [], 'result' => ['image' => '%%% not base64 %%%']], 200, 'without a readable image'],
]);

test('the image is drawn by Gemini when the install picks it', function () {
    config(['trypost.content_plan.image_provider' => 'gemini']);
    ContentPlanCaptionWriter::fake(['Caption']);
    Image::fake([$this->png]);
    Http::fake();

    GenerateContentPlanIdea::dispatch($this->idea);

    expect($this->idea->fresh()->media)->toHaveCount(1);

    Image::assertGenerated(fn ($prompt): bool => str_contains($prompt->prompt, 'IS YOUR FANPAGE READY?'));
    Http::assertNotSent(fn (Request $request): bool => $request->url() === cloudflareImageUrl());
});

test('the caption is written by Llama on Cloudflare by default', function () {
    fakeCloudflare([cloudflareChatUrl() => Http::response([
        'id' => 'chatcmpl-1',
        'object' => 'chat.completion',
        'model' => '@cf/meta/llama-3.3-70b-instruct-fp8-fast',
        'choices' => [['index' => 0, 'message' => ['role' => 'assistant', 'content' => 'Fanpage của bạn đã sẵn sàng chưa?'], 'finish_reason' => 'stop']],
        'usage' => ['prompt_tokens' => 10, 'completion_tokens' => 10, 'total_tokens' => 20],
    ])]);

    GenerateContentPlanIdea::dispatch($this->idea);

    expect($this->idea->fresh()->body)->toBe('Fanpage của bạn đã sẵn sàng chưa?')
        ->and($this->idea->fresh()->generation_status)->toBe(GenerationStatus::Generated);

    Http::assertSent(fn (Request $request): bool => $request->url() === cloudflareChatUrl()
        && $request->hasHeader('Authorization', 'Bearer cloudflare-secret-token')
        && $request['model'] === '@cf/meta/llama-3.3-70b-instruct-fp8-fast'
        && str_contains(json_encode($request['messages'], JSON_UNESCAPED_UNICODE), 'Do not quote prices'));
});

test('a caption Cloudflare refuses fails the job', function () {
    fakeCloudflare([cloudflareChatUrl() => Http::response(['success' => false, 'errors' => [['code' => 5007, 'message' => 'No such model']]], 400)]);

    expect(fn () => GenerateContentPlanIdea::dispatch($this->idea))->toThrow(RequestException::class);

    expect($this->idea->fresh()->generation_status)->toBe(GenerationStatus::Failed)
        ->and($this->idea->fresh()->body)->toBeNull();

    Queue::assertNotPushed(SendNotification::class);
});

test('the caption is written by Gemini when the install picks it', function () {
    config(['ai.content_plan_provider' => 'gemini', 'ai.providers.gemini.key' => 'gemini-key']);
    fakeCloudflare([
        config('ai.providers.gemini.url').'*' => Http::response([
            'candidates' => [['content' => ['role' => 'model', 'parts' => [['text' => 'Gemini caption']]], 'finishReason' => 'STOP']],
            'usageMetadata' => ['promptTokenCount' => 10, 'candidatesTokenCount' => 10, 'totalTokenCount' => 20],
        ]),
    ]);

    GenerateContentPlanIdea::dispatch($this->idea);

    expect($this->idea->fresh()->body)->toBe('Gemini caption');

    Http::assertNotSent(fn (Request $request): bool => $request->url() === cloudflareChatUrl());
});
