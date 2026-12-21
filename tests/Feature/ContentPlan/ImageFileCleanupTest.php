<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Actions\Workspace\PurgeWorkspace;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Storage;

function cleanupDisk(): string
{
    return (string) config('filesystems.default');
}

function cleanupFile(string $path): string
{
    Storage::disk(cleanupDisk())->put($path, 'x');

    return $path;
}

/**
 * A file written two hours ago: the prune command reads the file's own modification time, which comes from the
 * filesystem's clock, so a file written just now can read a second ahead of the app's clock.
 */
function cleanupOldFile(string $path): string
{
    cleanupFile($path);
    touch(Storage::disk(cleanupDisk())->path($path), now()->subHours(2)->getTimestamp());

    return $path;
}

function cleanupImage(Workspace $workspace, ?ContentPlan $plan = null, ?ContentPlanItem $item = null, ?string $path = null): ContentPlanImage
{
    $path ??= cleanupFile(StoreContentPlanImages::DIRECTORY."/{$workspace->id}/".fake()->uuid().'.png');

    return ContentPlanImage::query()->create([
        'workspace_id' => $workspace->id, 'content_plan_id' => $plan?->id, 'content_plan_item_id' => $item?->id,
        'position' => 1, 'disk' => cleanupDisk(), 'path' => $path, 'original_name' => 'a.png', 'mime_type' => 'image/png', 'size' => 1,
    ]);
}

beforeEach(function () {
    Storage::fake(cleanupDisk());

    $this->user = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);
    $this->brand = BrandProfile::query()->create(['workspace_id' => $this->workspace->id, 'name' => 'Brand', 'timezone' => 'UTC', 'pillars' => []]);
    $this->plan = ContentPlan::query()->create(['workspace_id' => $this->workspace->id, 'brand_profile_id' => $this->brand->id, 'month' => now()->addMonthNoOverflow()->startOfMonth()->toDateString()]);
    $this->item = $this->plan->items()->create(['code' => 'P01', 'position' => 1, 'status' => ItemStatus::Approved, 'publish_at' => now()->addWeek(), 'pillar' => 'C1', 'hook' => 'Hook']);
});

test('deleting an image deletes its file', function () {
    $image = cleanupImage($this->workspace, $this->plan, $this->item);

    $image->delete();

    Storage::disk(cleanupDisk())->assertMissing($image->path);
});

test('a file another image still points at stays', function () {
    $first = cleanupImage($this->workspace, $this->plan, $this->item);
    cleanupImage($this->workspace, $this->plan, $this->item, $first->path);

    $first->delete();

    Storage::disk(cleanupDisk())->assertExists($first->path);
});

test('deleting an image whose file is already gone still succeeds', function () {
    $image = cleanupImage($this->workspace, $this->plan, $this->item);
    Storage::disk(cleanupDisk())->delete($image->path);

    expect($image->delete())->toBeTrue()
        ->and(ContentPlanImage::query()->count())->toBe(0);
});

test('deleting a post, a plan, a brand or a workspace takes the files of their images', function (string $removed) {
    $image = cleanupImage($this->workspace, $this->plan, $this->item);
    $loose = cleanupImage($this->workspace);

    match ($removed) {
        'post' => $this->item->delete(),
        'plan' => $this->plan->delete(),
        'brand' => $this->brand->delete(),
        'workspace' => PurgeWorkspace::execute($this->workspace),
    };

    Storage::disk(cleanupDisk())->assertMissing($image->path);
    Storage::disk(cleanupDisk())->{$removed === 'workspace' ? 'assertMissing' : 'assertExists'}($loose->path);
})->with(['post', 'plan', 'brand', 'workspace']);

test('discarding the AI drafts of a plan takes the files of their images', function () {
    $draft = $this->plan->items()->create(['code' => 'P02', 'position' => 2, 'status' => ItemStatus::AiDraft, 'publish_at' => now()->addWeek(), 'pillar' => 'C1', 'hook' => 'Draft']);
    $image = cleanupImage($this->workspace, $this->plan, $draft);
    $kept = cleanupImage($this->workspace, $this->plan, $this->item);

    $this->actingAs($this->user)->delete(route('app.content-plans.drafts.discard', $this->plan))->assertRedirect();

    Storage::disk(cleanupDisk())->assertMissing($image->path);
    Storage::disk(cleanupDisk())->assertExists($kept->path);
});

test('the prune command lists orphan files without deleting them on a dry run', function () {
    $kept = cleanupImage($this->workspace, $this->plan, $this->item);
    $orphan = cleanupOldFile(StoreContentPlanImages::DIRECTORY."/{$this->workspace->id}/orphan.png");

    $this->artisan('content-plans:prune-image-files', ['--dry-run' => true])
        ->expectsOutputToContain('orphan.png')
        ->expectsOutputToContain('1 orphan file(s), 1 B, would be deleted.')
        ->assertSuccessful();

    Storage::disk(cleanupDisk())->assertExists($orphan);
    Storage::disk(cleanupDisk())->assertExists($kept->path);
});

test('the prune command deletes orphan files only, and only under the content plan folder', function () {
    $kept = cleanupImage($this->workspace, $this->plan, $this->item);
    $orphan = cleanupOldFile(StoreContentPlanImages::DIRECTORY."/{$this->workspace->id}/orphan.png");
    $outside = cleanupOldFile("medias/other/{$this->workspace->id}/photo.png");
    $sibling = cleanupOldFile('medias/content-plans-old/photo.png');

    $this->artisan('content-plans:prune-image-files')
        ->expectsOutputToContain('1 orphan file(s), 1 B, deleted.')
        ->assertSuccessful();

    Storage::disk(cleanupDisk())->assertMissing($orphan);
    Storage::disk(cleanupDisk())->assertExists([$kept->path, $outside, $sibling]);
});

test('the prune command leaves a file written in the last hour alone by default', function () {
    $fresh = cleanupFile(StoreContentPlanImages::DIRECTORY."/{$this->workspace->id}/fresh.png");

    $this->artisan('content-plans:prune-image-files')->expectsOutputToContain('0 orphan file(s)')->assertSuccessful();

    Storage::disk(cleanupDisk())->assertExists($fresh);
});
