<?php

declare(strict_types=1);

use App\Enums\ContentPlan\ItemStatus;
use App\Jobs\AiImage\GenerateAiImage;
use App\Models\AiImage;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    config()->set('trypost.image_studio.enabled', true);
    Storage::fake((string) config('filesystems.default'));
    Queue::fake([GenerateAiImage::class]);

    $this->owner = User::factory()->create();
    $this->workspace = Workspace::factory()->create(['user_id' => $this->owner->id]);
    $this->workspace->members()->attach($this->owner->id, membershipPivot('admin'));
    $this->owner->update(['current_workspace_id' => $this->workspace->id]);
    $brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'name' => 'First Post',
        'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $brand->id,
        'month' => '2027-03-01',
    ]);
    $this->item = $this->plan->items()->create([
        'position' => 1,
        'code' => 'P01',
        'status' => ItemStatus::Approved,
        'caption' => 'Cà phê sáng giảm 30%',
    ]);
});

test('the button asks for an image drawn from the post text', function () {
    $this->actingAs($this->owner)
        ->postJson(route('app.content-plans.items.ai-images.store', $this->item), ['size' => 'square'])
        ->assertSuccessful();

    expect(AiImage::query()->sole()->prompt)->toContain('Cà phê sáng giảm 30%');
    Queue::assertPushed(GenerateAiImage::class);
});

test('a finished image is put on the post', function () {
    $image = AiImage::factory()->ready()->for($this->workspace)->create();

    $this->actingAs($this->owner)
        ->post(route('app.content-plans.items.ai-images.attach', [$this->item, $image]))
        ->assertRedirect();

    expect($this->item->images()->count())->toBe(1);
});

test('an image of another workspace cannot be put on the post', function () {
    $image = AiImage::factory()->ready()->create();

    $this->actingAs($this->owner)
        ->post(route('app.content-plans.items.ai-images.attach', [$this->item, $image]))
        ->assertNotFound();
});
