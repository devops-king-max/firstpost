<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Review;

use App\Actions\ContentPlan\Module\Publish\PublishToFacebookPage;
use App\Enums\ContentPlan\ItemStatus;
use App\Mail\ContentPlanReviewRequested;
use App\Models\ContentPlan;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanReview;
use App\Models\User;
use App\Support\ContentPlan\PlanDates;
use App\Support\ContentPlan\PlanMail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sends the boss a new review round: every post of the month not approved yet that is finished (its caption written
 * and its design images uploaded; AI drafts excluded), by email with a signed link that works without signing in.
 * The posts become "Chờ duyệt".
 */
class SendContentPlanReview
{
    public static function execute(ContentPlan $plan, User $sender): ContentPlanReview
    {
        $plan->loadMissing('brand.workspace');
        $approver = $plan->brand->approver_email ?: $plan->brand->workspace?->idea_approver_email;

        if (blank($approver)) {
            throw ValidationException::withMessages(['review' => __('content_plans.review.no_approver')]);
        }

        $items = self::sendable($plan);

        if ($items->isEmpty() && self::waiting($plan)->isNotEmpty()) {
            throw ValidationException::withMessages(['review' => __('content_plans.review.not_ready')]);
        }

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['review' => __('content_plans.review.nothing_to_send')]);
        }

        $timezone = $plan->brand->tz();

        $review = DB::transaction(function () use ($plan, $sender, $approver, $items, $timezone): ContentPlanReview {
            $review = $plan->reviews()->create([
                'round' => (int) $plan->reviews()->max('round') + 1,
                'approver_email' => $approver,
                'sent_by' => $sender->id,
                'sent_at' => now(),
                'expires_at' => now()->addDays((int) config('content_plans.review_days', 14)),
                'items' => $items->map(fn (ContentPlanItem $item): array => self::snapshot($item, $timezone))->values()->all(),
            ]);

            ContentPlanItem::query()->whereKey($items->modelKeys())->update(['status' => ItemStatus::PendingReview]);

            return $review;
        });

        PlanMail::send($approver, new ContentPlanReviewRequested($review->id), $sender->preferredLocale());

        return $review;
    }

    /**
     * @return Collection<int, ContentPlanItem>
     */
    public static function sendable(ContentPlan $plan): Collection
    {
        return self::waiting($plan)
            ->filter(fn (ContentPlanItem $item): bool => self::ready($item))
            ->values();
    }

    /**
     * The posts not approved yet (AI drafts excluded), finished or not, in publish order.
     *
     * @return Collection<int, ContentPlanItem>
     */
    public static function waiting(ContentPlan $plan): Collection
    {
        return $plan->items()
            ->with('images')
            ->get()
            ->reject(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::AiDraft || $item->status->isApproved())
            ->sortBy(fn (ContentPlanItem $item): string => $item->publish_at?->format('YmdHi') ?? '99999999'.$item->code)
            ->values();
    }

    /**
     * The boss reviews the finished post: it has its caption and at least one design image.
     */
    public static function ready(ContentPlanItem $item): bool
    {
        return filled($item->caption) && $item->images->isNotEmpty();
    }

    /**
     * The post as the boss sees it in this round, kept for the round history.
     *
     * @return array<string, mixed>
     */
    private static function snapshot(ContentPlanItem $item, string $timezone): array
    {
        return [
            'id' => $item->id,
            'code' => $item->code,
            'publish_cell' => PlanDates::publishCell($item->publish_at, $timezone),
            'pillar' => $item->pillar,
            'angle' => $item->angle,
            'hook' => $item->hook,
            'image_text' => $item->image_text,
            'caption_points' => $item->caption_points,
            'cta' => $item->cta,
            'why_now' => $item->why_now,
            'previous_feedback' => $item->status === ItemStatus::NeedsChanges ? $item->boss_feedback : null,
            'caption' => PublishToFacebookPage::message($item),
            'images' => $item->images->sortBy('position')->map(fn (ContentPlanImage $image): string => $image->url())->values()->all(),
        ];
    }
}
