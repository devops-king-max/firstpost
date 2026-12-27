<?php

declare(strict_types=1);

use App\Actions\AiImage\DrawAiImage;
use App\Actions\Workspace\PurgeWorkspace;
use App\Ai\Agents\ImageDesigner;
use App\Enums\AiImage\Size;
use App\Enums\AiImage\Status;
use App\Exceptions\AiImage\InvalidDesignException;
use App\Jobs\AiImage\GenerateAiImage;
use App\Models\AiImage;
use App\Models\Media;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    config()->set('trypost.image_studio.enabled', true);
    config()->set('ai.providers.image_studio.key', 'test-key');
    Storage::fake((string) config('filesystems.default'));
    Queue::fake([GenerateAiImage::class]);

    $this->owner = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->owner->id]);
    $this->member = User::factory()->create(['account_id' => $this->owner->account_id, 'current_workspace_id' => $this->workspace->id]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->workspace->members()->attach($this->member->id, membershipPivot('member'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
});

test('the page lists the images of the workspace only', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();
    AiImage::factory()->create();

    $this->actingAs($this->member)->get(route('app.images.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('images/Index')
            ->where('imageStudioEnabled', true)
            ->has('sizes', 4)
            ->has('images.data', 1)
            ->where('images.data.0.id', $image->id)
            ->where('images.data.0.can_delete', false)
            ->missing('images.data.0.svg'));
});

test('everything is off without a key', function () {
    config()->set('trypost.image_studio.enabled', false);

    $this->actingAs($this->member)->get(route('app.images.index'))->assertNotFound();
    $this->post(route('app.images.store'), ['prompt' => 'x', 'size' => 'square'])->assertNotFound();
});

test('a member asks for an image', function () {
    $this->actingAs($this->member)
        ->post(route('app.images.store'), ['prompt' => 'Poster cà phê', 'size' => 'story'])
        ->assertRedirect(route('app.images.index'));

    $image = AiImage::query()->sole();

    expect($image->only(['workspace_id', 'user_id', 'prompt', 'size', 'status', 'base_svg']))->toBe([
        'workspace_id' => $this->workspace->id,
        'user_id' => $this->member->id,
        'prompt' => 'Poster cà phê',
        'size' => Size::Story,
        'status' => Status::Generating,
        'base_svg' => null,
    ]);
    Queue::assertPushedOn(GenerateAiImage::QUEUE, GenerateAiImage::class);
});

test('a request needs a prompt and a known size', function () {
    $this->actingAs($this->member)
        ->post(route('app.images.store'), ['prompt' => '', 'size' => 'huge'])
        ->assertSessionHasErrors(['prompt', 'size']);
});

test('a change becomes a new image that starts from the first one', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create(['size' => Size::Landscape]);

    $this->actingAs($this->member)->post(route('app.images.revise', $image), ['prompt' => 'Nền xanh'])->assertRedirect();

    $revision = AiImage::query()->whereKeyNot($image->id)->sole();

    expect($revision->base_svg)->toBe($image->svg)
        ->and($revision->size)->toBe(Size::Landscape)
        ->and($image->refresh()->status)->toBe(Status::Ready);
});

test('another workspace cannot reach an image', function () {
    $image = AiImage::factory()->ready()->create();
    $this->actingAs($this->owner);

    $this->post(route('app.images.revise', $image), ['prompt' => 'x'])->assertNotFound();
    $this->post(route('app.images.retry', $image))->assertNotFound();
    $this->post(route('app.images.copy', $image))->assertNotFound();
    $this->get(route('app.images.download', $image))->assertNotFound();
    $this->delete(route('app.images.destroy', $image))->assertNotFound();
    $this->getJson(route('app.images.status', ['ids' => [$image->id]]))->assertOk()->assertExactJson([]);
});

test('the drawing is stored as a png', function () {
    Process::fake(['*' => Process::result('png-bytes')]);
    ImageDesigner::fake(['<svg xmlns="http://www.w3.org/2000/svg"><rect width="5" height="5"/></svg>']);
    $image = AiImage::factory()->for($this->workspace)->create(['prompt' => 'Poster', 'base_svg' => '<svg id="first"/>']);

    app()->call([new GenerateAiImage($image), 'handle']);

    $image->refresh();

    expect($image->status)->toBe(Status::Ready)
        ->and($image->svg)->toContain('<rect')
        ->and(Storage::disk($image->disk)->get($image->path))->toStartWith('png-bytes');
    ImageDesigner::assertPrompted(fn ($prompt): bool => $prompt->prompt === 'Poster'
        && str_contains($prompt->agent->instructions(), '<svg id="first"/>'));
});

test('an answer that is not a drawing leaves the image waiting for the next try, then failed', function () {
    ImageDesigner::fake(['I cannot.']);
    $image = AiImage::factory()->for($this->workspace)->create();
    $job = new GenerateAiImage($image);

    expect(fn () => app()->call([$job, 'handle']))->toThrow(InvalidDesignException::class)
        ->and($image->refresh()->status)->toBe(Status::Generating);

    $job->failed(null);

    expect($image->refresh()->status)->toBe(Status::Failed);
});

test('an image deleted while it is drawn leaves no file', function () {
    $image = AiImage::factory()->for($this->workspace)->create();
    ImageDesigner::fake(['<svg xmlns="http://www.w3.org/2000/svg"></svg>']);
    Process::fake(function () use ($image) {
        AiImage::query()->whereKey($image->id)->delete();

        return Process::result('png-bytes');
    });

    app(DrawAiImage::class)->execute($image);

    expect(Storage::disk((string) config('filesystems.default'))->allFiles())->toBe([]);
});

test('a failed image is retried once', function () {
    $image = AiImage::factory()->failed()->for($this->workspace)->create();
    $this->actingAs($this->member);

    $this->post(route('app.images.retry', $image))->assertRedirect();
    $this->post(route('app.images.retry', $image))->assertRedirect();

    expect($image->refresh()->status)->toBe(Status::Generating);
    Queue::assertPushed(GenerateAiImage::class, 1);
});

test('using an image in a post gives the composer a copy', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();

    $response = $this->actingAs($this->member)->postJson(route('app.images.copy', $image))->assertSuccessful();

    $media = Media::query()->sole();

    expect($response->json('id'))->toBe($media->id)
        ->and($media->collection)->toBe(Media::COLLECTION_UPLOADS)
        ->and($response->json('upload_token'))->toBe($media->upload_token)->not->toBeNull()
        ->and($media->path)->not->toBe($image->path);
});

test('an image that is not ready cannot be used', function () {
    $image = AiImage::factory()->for($this->workspace)->create();
    $this->actingAs($this->member);

    $this->postJson(route('app.images.copy', $image))->assertConflict();
    $this->post(route('app.images.revise', $image), ['prompt' => 'x'])->assertConflict();
    $this->get(route('app.images.download', $image))->assertNotFound();
});

test('an image is deleted with its file by its author or an admin', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create(['user_id' => $this->owner->id]);

    $this->actingAs($this->member)->delete(route('app.images.destroy', $image))->assertForbidden();
    $this->actingAs($this->owner)->delete(route('app.images.destroy', $image))->assertRedirect();

    $this->assertModelMissing($image);
    Storage::disk($image->disk)->assertMissing($image->path);
});

test('deleting the workspace deletes its files', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();

    PurgeWorkspace::execute($this->workspace);

    $this->assertModelMissing($image);
    Storage::disk($image->disk)->assertMissing($image->path);
});

test('the ai-images supervisor alone works the queue and outlives the job', function () {
    $others = collect(config('horizon.defaults'))->except('ai-images')->flatMap(fn (array $supervisor): array => (array) data_get($supervisor, 'queue', []));
    $timeout = (new ReflectionClass(GenerateAiImage::class))->getProperty('timeout')->getDefaultValue();

    expect(config('horizon.defaults.ai-images.queue'))->toBe([GenerateAiImage::QUEUE])
        ->and($others)->not->toContain(GenerateAiImage::QUEUE)
        ->and(config('horizon.environments.production.ai-images'))->toBeArray()
        ->and(config('horizon.defaults.ai-images.timeout'))->toBeGreaterThan($timeout)
        ->and($timeout)->toBeGreaterThan(DrawAiImage::AI_TIMEOUT_SECONDS);
});

test('the page does not share its address with a public folder', function () {
    // The web server serves an existing folder of `public` itself, so the page would never open.
    expect(file_exists(public_path(trim(route('app.images.index', absolute: false), '/'))))->toBeFalse();
});
