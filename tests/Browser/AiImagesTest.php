<?php

declare(strict_types=1);

use App\Enums\AiImage\Status;
use App\Jobs\AiImage\GenerateAiImage;
use App\Models\AiImage;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    config()->set('trypost.image_studio.enabled', true);
    Queue::fake([GenerateAiImage::class]);

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
    ]);
    $this->workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    connectAiTo($this->user);
    $this->actingAs($this->user);
});

test('an image asked for shows up by itself once it is drawn', function () {
    $page = visit(route('app.images.index'));
    waitFor($page, '@empty-state');

    $page->type('@image-prompt', 'Poster cà phê sáng')
        ->click('@image-size-story')
        ->click('@image-submit');
    waitFor($page, '[data-status="generating"]');

    $image = AiImage::query()->sole();
    $drawn = AiImage::factory()->ready()->make(['workspace_id' => $this->workspace->id]);
    $image->update(['status' => Status::Ready, 'disk' => $drawn->disk, 'path' => $drawn->path]);

    waitFor($page, "@ai-image-{$image->id} [data-testid=\"ai-image-picture\"]");
    $page->assertNoJavaScriptErrors();
});

test('an image goes into a new post', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();

    $page = visit(route('app.images.index'));
    waitFor($page, "@ai-image-{$image->id}");
    $page->click('@ai-image-use');

    waitForOpen($page, '@post-composer-dialog');
    waitForCount($page, '@composer-media-item', 1);
    $page->assertNoJavaScriptErrors();
});

test('an image is changed into a new one and deleted', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();

    $page = visit(route('app.images.index'));
    waitFor($page, "@ai-image-{$image->id}");
    $page->click('@ai-image-revise');
    waitForOpen($page, '@revise-image-dialog');
    $page->type('@revise-image-prompt', 'Nền xanh')->click('@revise-image-submit');
    waitForGone($page, '@revise-image-dialog');
    waitForCount($page, '[data-status]', 2);

    $page->click("[data-testid=\"ai-image-{$image->id}\"] [data-testid=\"ai-image-delete\"]");
    waitFor($page, '@confirm-delete-action');
    $page->click('@confirm-delete-action');
    waitForGone($page, "@ai-image-{$image->id}");

    $this->assertModelMissing($image);
    $page->assertNoJavaScriptErrors();
});
