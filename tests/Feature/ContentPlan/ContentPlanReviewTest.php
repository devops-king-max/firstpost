<?php

declare(strict_types=1);

use App\Ai\Agents\ContentPlanItemReviser;
use App\Enums\ContentPlan\ItemStatus;
use App\Mail\ContentPlanReviewRequested;
use App\Mail\ContentPlanReviewSubmitted;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Mail::fake();
    Storage::fake(config('filesystems.default'));

    $this->user = User::factory()->create(['locale' => 'vi']);
    $this->workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $this->workspace->id]);

    $this->brand = BrandProfile::query()->create([
        'workspace_id' => $this->workspace->id,
        'name' => 'First Post',
        'approver_email' => 'boss@example.com',
        'pillars' => [['code' => 'C1', 'name' => 'Chuyên môn', 'color' => '#D9E1F2']],
    ]);
    $this->plan = ContentPlan::query()->create([
        'workspace_id' => $this->workspace->id,
        'brand_profile_id' => $this->brand->id,
        'month' => '2027-03-01',
    ]);

    // every post is finished (caption and a design image): only finished posts go to the boss
    $make = function (string $code, ItemStatus $status, string $at) {
        $item = $this->plan->items()->create([
            'code' => $code, 'position' => (int) substr($code, 1), 'status' => $status,
            'publish_at' => $at, 'pillar' => 'C1', 'hook' => "Tiêu đề {$code}", 'caption_points' => 'Ý chính',
            'caption' => "Caption {$code}",
        ]);
        reviewImage($item);

        return $item;
    };
    $this->p1 = $make('P01', ItemStatus::Planned, '2027-03-02 13:00:00');
    $this->p2 = $make('P02', ItemStatus::Planned, '2027-03-06 01:00:00');
    $this->p3 = $make('P03', ItemStatus::Approved, '2027-03-09 13:00:00');
    $this->draft = $make('P04', ItemStatus::AiDraft, '2027-03-13 01:00:00');
});

function reviewImage(ContentPlanItem $item): void
{
    $path = "medias/content-plans/{$item->code}.png";
    Storage::put($path, 'png');
    $item->images()->create([
        'content_plan_id' => $item->content_plan_id, 'position' => 0, 'disk' => config('filesystems.default'),
        'path' => $path, 'original_name' => "{$item->code}.png", 'mime_type' => 'image/png', 'size' => 3,
    ]);
}

function sendRound($test): ContentPlanReview
{
    $test->actingAs($test->user)->post(route('app.content-plans.review', $test->plan))->assertSessionHasNoErrors();

    return ContentPlanReview::query()->orderByDesc('round')->firstOrFail();
}

test('sending a round emails the boss the posts not approved yet, AI drafts left out', function () {
    $review = sendRound($this);

    expect($review->round)->toBe(1)
        ->and(collect($review->items)->pluck('code')->all())->toBe(['P01', 'P02'])
        ->and($review->expires_at->diffInDays(now(), true))->toBeGreaterThan(13.9)
        ->and($this->p1->fresh()->status)->toBe(ItemStatus::PendingReview)
        ->and($this->p3->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($this->draft->fresh()->status)->toBe(ItemStatus::AiDraft);

    Mail::assertQueued(ContentPlanReviewRequested::class, fn ($mail) => $mail->hasTo('boss@example.com') && $mail->reviewId === $review->id);
});

test('the boss email lists the posts and a signed link to the review page', function () {
    $review = sendRound($this);

    $html = (new ContentPlanReviewRequested($review->id))->render();

    expect($html)->toContain('Tiêu đề P01', 'Tiêu đề P02', 'signature=')
        ->not->toContain('Tiêu đề P03');
});

test('the review page needs the signature and works without signing in', function () {
    $review = sendRound($this);
    auth()->logout();

    $this->get(route('content-plan-review.show', $review))->assertForbidden();
    $this->get($review->url())->assertOk()->assertSee('Tiêu đề P01')->assertSee('Gửi kết quả');
});

test('the boss answer approves ticked posts, sends the others back and tells the sender', function () {
    $review = sendRound($this);
    auth()->logout();

    $this->post($review->submitUrl(), ['answers' => [
        $this->p1->id => ['approved' => '1', 'feedback' => 'Ổn'],
        $this->p2->id => ['approved' => '0', 'feedback' => 'Đổi góc nhìn 8/3'],
    ]])->assertRedirect($review->url());

    expect($this->p1->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($this->p1->fresh()->boss_approved)->toBeTrue()
        ->and($this->p2->fresh()->status)->toBe(ItemStatus::NeedsChanges)
        ->and($this->p2->fresh()->boss_feedback)->toBe('Đổi góc nhìn 8/3')
        ->and($review->fresh()->state())->toBe('answered');

    Mail::assertQueued(ContentPlanReviewSubmitted::class, fn ($mail) => $mail->hasTo($this->user->email));

    // a second answer to the same round is refused
    $this->post($review->submitUrl(), ['answers' => []])->assertStatus(410);
    $this->get($review->url())->assertOk()->assertSee('Đổi góc nhìn 8/3');
});

test('sending again only sends the posts still not approved, as a new round', function () {
    $first = sendRound($this);
    $this->post($first->submitUrl(), ['answers' => [
        $this->p1->id => ['approved' => '1'],
        $this->p2->id => ['approved' => '0', 'feedback' => 'Sửa tiêu đề'],
    ]]);

    $second = sendRound($this);

    expect($second->round)->toBe(2)
        ->and(collect($second->items)->pluck('code')->all())->toBe(['P02'])
        ->and($second->items[0]['previous_feedback'])->toBe('Sửa tiêu đề');

    $this->actingAs($this->user)
        ->get(route('app.content-plans.index', ['brand' => $this->brand->id, 'month' => '2027-03']))
        ->assertInertia(fn ($page) => $page
            ->where('plan.review.sendable', 1)
            ->where('plan.review.rounds.0.round', 2)
            ->where('plan.review.rounds.0.state', 'waiting')
            ->where('plan.review.rounds.1.items.1.feedback', 'Sửa tiêu đề'));
});

test('an older round cannot be answered once a newer one was sent, nor after it expires', function () {
    $first = sendRound($this);
    $this->p1->update(['status' => ItemStatus::Planned]);
    $second = sendRound($this);

    $this->post($first->submitUrl(), ['answers' => []])->assertStatus(410);
    expect($first->fresh()->state())->toBe('replaced');

    $this->travel(15)->days();
    $this->post($second->submitUrl(), ['answers' => []])->assertStatus(410);
    $this->get($second->url())->assertOk()->assertSee('hết hạn');
});

test('a round cannot be sent without an approver or without posts to review', function () {
    $this->brand->update(['approver_email' => null]);
    $this->actingAs($this->user)->post(route('app.content-plans.review', $this->plan))->assertSessionHasErrors('review');

    $this->brand->update(['approver_email' => 'boss@example.com']);
    $this->plan->items()->update(['status' => ItemStatus::Approved]);
    $this->actingAs($this->user)->post(route('app.content-plans.review', $this->plan))->assertSessionHasErrors('review');

    Mail::assertNothingQueued();
});

test('dry run writes the boss email to the log mailer instead of sending it', function () {
    config(['content_plans.dry_run' => true]);

    sendRound($this);

    Mail::assertQueued(ContentPlanReviewRequested::class, fn ($mail) => $mail->mailer === 'log');
});

test('the AI proposes a rewrite that follows the feedback without saving it', function () {
    ContentPlanItemReviser::fake(['{"angle":"Góc mới","hook":"Tiêu đề mới theo góp ý","image_text":"CHỮ MỚI","caption_points":"Ý mới","cta":"Inbox","why_now":"Vì 8/3","notes":""}']);
    $this->p2->update(['status' => ItemStatus::NeedsChanges, 'boss_feedback' => 'Đổi tiêu đề cho mềm hơn']);

    $this->actingAs($this->user)
        ->postJson(route('app.content-plans.items.revise', $this->p2), ['feedback' => 'Đổi tiêu đề cho mềm hơn'])
        ->assertOk()
        ->assertJsonPath('fields.hook', 'Tiêu đề mới theo góp ý');

    expect($this->p2->fresh()->hook)->toBe('Tiêu đề P02');
    ContentPlanItemReviser::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Đổi tiêu đề cho mềm hơn'));

    $this->actingAs($this->user)
        ->postJson(route('app.content-plans.items.revise', $this->p1), ['feedback' => ''])
        ->assertStatus(422);
});

test('nobody filling the table can approve a post or write on the boss column', function () {
    $update = fn (ContentPlanItem $item, string $field, mixed $value) => $this->actingAs($this->user)
        ->patch(route('app.content-plans.items.update', $item), ['field' => $field, 'value' => $value]);

    $update($this->p1, 'boss_approved', true)->assertSessionHasErrors('field');
    $update($this->p1, 'boss_feedback', 'Tự ghi')->assertSessionHasErrors('field');
    $update($this->p1, 'status', 'approved')->assertSessionHasErrors('value');
    $update($this->p1, 'status', 'scheduled')->assertSessionHasErrors('value');

    expect($this->p1->fresh()->only(['status', 'boss_approved', 'boss_feedback']))
        ->toBe(['status' => ItemStatus::Planned, 'boss_approved' => false, 'boss_feedback' => null]);

    // a post the boss approved still moves along by hand
    $update($this->p3, 'status', 'written')->assertSessionHasNoErrors();

    expect($this->p3->fresh()->status)->toBe(ItemStatus::Written);
});

test('a post with no tick and no feedback keeps waiting and the round stays open for it', function () {
    $review = sendRound($this);
    auth()->logout();

    $this->post($review->submitUrl(), ['answers' => [
        $this->p1->id => ['approved' => '1', 'feedback' => ''],
        $this->p2->id => ['approved' => '0', 'feedback' => '  '],
    ]])->assertRedirect($review->url());

    expect($this->p1->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($this->p2->fresh()->status)->toBe(ItemStatus::PendingReview)
        ->and($review->fresh()->state())->toBe('waiting')
        ->and($review->fresh()->submitted_at)->toBeNull();
    Mail::assertNotQueued(ContentPlanReviewSubmitted::class);

    // the page shows the answer already given and still asks for the other one
    $this->get($review->url())->assertOk()
        ->assertDontSee("answers[{$this->p1->id}][approved]", false)
        ->assertSee("answers[{$this->p2->id}][approved]", false);

    // an answer already given stands; the last answer closes the round
    $this->post($review->submitUrl(), ['answers' => [
        $this->p1->id => ['approved' => '0', 'feedback' => 'Đổi ý'],
        $this->p2->id => ['approved' => '1'],
    ]])->assertRedirect($review->url());

    expect($this->p1->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($this->p2->fresh()->status)->toBe(ItemStatus::Approved)
        ->and($review->fresh()->state())->toBe('answered');
    Mail::assertQueued(ContentPlanReviewSubmitted::class, 1);
});

test('sending the review page back empty decides nothing and says so', function () {
    $review = sendRound($this);
    auth()->logout();

    $this->followingRedirects()->post($review->submitUrl(), ['answers' => []])
        ->assertOk()->assertSee(__('content_plans.review.page_nothing', [], 'vi'));

    expect($this->p1->fresh()->status)->toBe(ItemStatus::PendingReview)
        ->and($review->fresh()->state())->toBe('waiting');
});

test('feedback in a partial answer reaches the sender without listing the posts still waiting', function () {
    $review = sendRound($this);

    $this->post($review->submitUrl(), ['answers' => [
        $this->p1->id => ['approved' => '0', 'feedback' => 'Đổi ảnh'],
    ]]);

    Mail::assertQueued(ContentPlanReviewSubmitted::class, 1);
    expect((new ContentPlanReviewSubmitted($review->id))->render())
        ->toContain('Tiêu đề P01', 'Đổi ảnh')
        ->not->toContain('Tiêu đề P02');
});

test('a post deleted from the plan does not keep its round open', function () {
    $review = sendRound($this);
    $this->p2->delete();

    $this->post($review->submitUrl(), ['answers' => [$this->p1->id => ['approved' => '1']]]);

    expect($review->fresh()->state())->toBe('answered');
});
