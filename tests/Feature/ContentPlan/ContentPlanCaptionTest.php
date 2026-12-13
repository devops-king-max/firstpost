<?php

declare(strict_types=1);

use App\Actions\ContentPlan\Module\Caption\SaveContentPlanCaption;
use App\Ai\Agents\PlanPostCaptionWriter;
use App\Enums\ContentPlan\ItemStatus;
use App\Jobs\ContentPlan\WriteContentPlanCaptions;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'name' => 'First Post',
        'tone' => 'Thân thiện',
        'hotline' => '0909 000 000',
        'hashtags' => '#FirstPost',
        'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $this->brand->id,
        'month' => '2027-03-01',
    ]);

    $make = fn (string $code, ItemStatus $status, string $at) => $this->plan->items()->create([
        'code' => $code, 'position' => (int) substr($code, 1), 'status' => $status, 'publish_at' => $at,
        'pillar' => 'C1', 'hook' => "Tiêu đề {$code}", 'caption_points' => 'Ý chính', 'cta' => 'Inbox',
    ]);
    $this->approved = $make('P01', ItemStatus::Approved, '2027-03-02 13:00:00');
    $this->other = $make('P02', ItemStatus::Approved, '2027-03-06 01:00:00');
    $this->planned = $make('P03', ItemStatus::Planned, '2027-03-09 13:00:00');
});

function captionAnswer(string $caption = 'Tiêu đề P01 — caption hoàn chỉnh'): string
{
    return json_encode(['caption' => $caption, 'hashtags' => 'FirstPost, #marketing #firstpost'], JSON_UNESCAPED_UNICODE);
}

test('the AI writes the caption of an approved post as version 1 and the post becomes written', function () {
    PlanPostCaptionWriter::fake([captionAnswer()]);

    $this->actingAs($this->user)
        ->post(route('app.content-plans.items.caption.write', $this->approved), ['guidance' => 'Ngắn gọn'])
        ->assertSessionHasNoErrors();

    $item = $this->approved->fresh();

    expect($item->caption)->toBe('Tiêu đề P01 — caption hoàn chỉnh')
        ->and($item->hashtags)->toBe('#FirstPost #marketing')
        ->and($item->status)->toBe(ItemStatus::Written)
        ->and($item->captions()->sole()->only(['version', 'source', 'guidance']))
        ->toBe(['version' => 1, 'source' => 'ai', 'guidance' => 'Ngắn gọn']);

    PlanPostCaptionWriter::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Tiêu đề P01')
        && str_contains($prompt->agent->instructions(), '0909 000 000')
        && str_contains($prompt->agent->instructions(), 'Ngắn gọn')
        && str_contains($prompt->agent->instructions(), 'Hotline: 0909 000 000'));
});

test('writing again keeps the earlier version and asks for a different one', function () {
    PlanPostCaptionWriter::fake([captionAnswer('Bản 1'), captionAnswer('Bản 2')]);
    $write = fn () => $this->actingAs($this->user)->post(route('app.content-plans.items.caption.write', $this->approved));

    $write()->assertSessionHasNoErrors();
    $write()->assertSessionHasNoErrors();

    expect($this->approved->fresh()->caption)->toBe('Bản 2')
        ->and($this->approved->captions()->pluck('caption', 'version')->all())->toBe([2 => 'Bản 2', 1 => 'Bản 1']);

    PlanPostCaptionWriter::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), '<previous_caption>'));
});

test('an AI draft or a published post gets no caption, while a planned post does before the boss reviews it', function () {
    PlanPostCaptionWriter::fake();

    $this->planned->update(['status' => ItemStatus::AiDraft]);

    $this->actingAs($this->user)
        ->post(route('app.content-plans.items.caption.write', $this->planned))
        ->assertSessionHasErrors('caption');
    $this->actingAs($this->user)
        ->put(route('app.content-plans.items.caption.update', $this->planned), ['caption' => 'x'])
        ->assertSessionHasErrors('caption');

    expect($this->planned->fresh()->caption)->toBeNull();
    PlanPostCaptionWriter::assertNeverPrompted();

    $this->planned->update(['status' => ItemStatus::Planned]);
    $this->actingAs($this->user)
        ->put(route('app.content-plans.items.caption.update', $this->planned), ['caption' => 'Viết trước khi gửi sếp'])
        ->assertSessionHasNoErrors();

    expect($this->planned->fresh()->caption)->toBe('Viết trước khi gửi sếp');
});

test('an answer without a caption is refused and nothing is saved', function () {
    PlanPostCaptionWriter::fake(['Xin lỗi, tôi không viết được.']);

    $this->actingAs($this->user)
        ->post(route('app.content-plans.items.caption.write', $this->approved))
        ->assertSessionHasErrors('caption');

    expect($this->approved->captions()->count())->toBe(0)
        ->and($this->approved->fresh()->status)->toBe(ItemStatus::Approved);
});

test('a hand edit is saved as a new version, an unchanged save adds none, and an old version can be used again', function () {
    $first = SaveContentPlanCaption::execute($this->approved, 'Bản AI', '#FirstPost', 'ai');
    $save = fn (array $data) => $this->actingAs($this->user)->put(route('app.content-plans.items.caption.update', $this->approved), $data);

    $save(['caption' => "Bản sửa tay\r\n", 'hashtags' => 'FirstPost'])->assertSessionHasNoErrors();
    $save(['caption' => 'Bản sửa tay', 'hashtags' => '#FirstPost'])->assertSessionHasNoErrors();

    $versions = $this->approved->captions()->get();
    expect($versions)->toHaveCount(2)
        ->and($versions->first()->only(['version', 'source', 'caption']))->toBe(['version' => 2, 'source' => 'manual', 'caption' => 'Bản sửa tay']);

    $this->actingAs($this->user)->post(route('app.content-plans.captions.restore', $first))->assertSessionHasNoErrors();

    expect($this->approved->fresh()->caption)->toBe('Bản AI')
        ->and($this->approved->captions()->count())->toBe(2);
});

test('the whole month is written in the background for the approved posts without a caption', function () {
    Queue::fake();
    SaveContentPlanCaption::execute($this->other, 'Đã có', null, 'manual');

    $this->actingAs($this->user)->post(route('app.content-plans.captions', $this->plan))->assertSessionHasNoErrors();
    Queue::assertPushed(WriteContentPlanCaptions::class);

    // a second start while it runs is refused
    $this->actingAs($this->user)->post(route('app.content-plans.captions', $this->plan))->assertSessionHasErrors('caption');

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page
            ->where('plan.writing.running', true)
            ->where('plan.writing.missing', 1)
            ->where('plan.progress.written', 1)
            ->where('plan.groups.0.items.1.captions.0.caption', 'Đã có'));
});

test('the month job writes each missing caption and reports the posts it could not write', function () {
    PlanPostCaptionWriter::fake([captionAnswer('Caption P01'), 'không có JSON']);
    $this->plan->update(['writing_status' => ContentPlan::AI_GENERATING]);

    (new WriteContentPlanCaptions($this->plan, $this->user))->handle();

    expect($this->approved->fresh()->caption)->toBe('Caption P01', (string) $this->plan->fresh()->writing_error)
        ->and($this->other->fresh()->caption)->toBeNull()
        ->and($this->planned->fresh()->caption)->toBeNull()
        ->and($this->plan->fresh()->writing_status)->toBe(ContentPlan::AI_FAILED)
        ->and($this->plan->fresh()->writing_error)->toContain('P02');
});

test('nothing to write when every post being prepared has a caption, and another workspace cannot write', function () {
    SaveContentPlanCaption::execute($this->approved, 'A', null, 'manual');
    SaveContentPlanCaption::execute($this->other, 'B', null, 'manual');
    SaveContentPlanCaption::execute($this->planned, 'C', null, 'manual');

    $this->actingAs($this->user)->post(route('app.content-plans.captions', $this->plan))->assertSessionHasErrors('caption');

    $stranger = User::factory()->create();
    $stranger->update(['current_workspace_id' => Workspace::factory()->create(['user_id' => $stranger->id])->id]);

    $this->actingAs($stranger)->post(route('app.content-plans.items.caption.write', $this->approved))->assertNotFound();
    $this->actingAs($stranger)->post(route('app.content-plans.captions.restore', $this->approved->captions()->first()))->assertNotFound();
});

test('the caption prompt signs with the brand contact details, labelled in the brand style', function () {
    PlanPostCaptionWriter::fake([captionAnswer('Bản 1'), captionAnswer('Bản 2')]);
    $this->brand->update(['website' => 'https://firstpost.vn', 'contact_email' => 'marketing@firstpost.com', 'address' => '539 Vườn Thơm', 'signature_style' => 'vi']);

    $this->actingAs($this->user)->post(route('app.content-plans.items.caption.write', $this->approved))->assertSessionHasNoErrors();

    PlanPostCaptionWriter::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Website: https://firstpost.vn')
        && str_contains($prompt->agent->instructions(), 'Hotline: 0909 000 000')
        && str_contains($prompt->agent->instructions(), 'Địa chỉ: 539 Vườn Thơm')
        && str_contains($prompt->agent->instructions(), '------------------------'));

    $this->brand->update(['signature_style' => 'en']);
    $this->actingAs($this->user)->post(route('app.content-plans.items.caption.write', $this->approved))->assertSessionHasNoErrors();

    PlanPostCaptionWriter::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Book now: https://firstpost.vn')
        && str_contains($prompt->agent->instructions(), 'Tel: 0909 000 000')
        && ! str_contains($prompt->agent->instructions(), '------------------------'));
});
