<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Caption;

use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Ai\Agents\PlanPostCaptionWriter;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanCaption;
use App\Models\ContentPlanItem;
use App\Models\User;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Has the AI write the Facebook caption and hashtags of an approved post, saved as a new version.
 */
class WriteContentPlanCaption
{
    private const int TIMEOUT_SECONDS = 180;

    public static function execute(ContentPlanItem $item, ?User $user = null, ?string $guidance = null): ContentPlanCaption
    {
        if (! self::writable($item)) {
            throw new RuntimeException(__('content_plans.caption.not_approved', ['code' => $item->code]));
        }

        $brand = $item->plan->brand;
        [$provider, $model] = GenerateMonthlyIdeas::model();
        $guidance = trim((string) $guidance);

        $response = (new PlanPostCaptionWriter([
            'brand' => $brand->name,
            'hotline' => $brand->hotline,
            'signature' => self::signature($brand),
            'separator' => $brand->signature_style === 'vi',
            'profile' => [
                'Description' => $brand->description,
                'Services and products' => $brand->services,
                'Audience' => $brand->audience,
                'Tone of voice' => $brand->tone,
                'Never say or do' => $brand->taboos,
                'Hotline' => $brand->hotline,
                'Website' => $brand->website,
                'Email' => $brand->contact_email,
                'Address' => $brand->address,
                'Brand hashtags' => $brand->hashtags,
            ],
            'post' => [
                'Pillar' => self::pillarName($item),
                'Angle' => $item->angle,
                'Hook' => $item->hook,
                'Text on the image' => $item->image_text,
                'Key points of the caption' => $item->caption_points,
                'Call to action' => $item->cta,
                'Why now' => $item->why_now,
                'Notes' => $item->notes,
                'Boss feedback' => $item->boss_feedback,
            ],
            'previous' => $item->caption,
            'guidance' => $guidance,
        ]))->prompt('Write the caption now.', provider: $provider, model: $model, timeout: self::TIMEOUT_SECONDS);

        $answer = (string) $response;
        $start = strpos($answer, '{');
        $end = strrpos($answer, '}');
        $data = $start !== false && $end !== false ? json_decode(substr($answer, $start, $end - $start + 1), true) : null;
        $caption = is_array($data) ? trim((string) ($data['caption'] ?? '')) : '';

        if ($caption === '') {
            throw new RuntimeException(__('content_plans.ai.bad_answer'));
        }

        return SaveContentPlanCaption::execute(
            $item,
            $caption,
            (string) ($data['hashtags'] ?? ''),
            ContentPlanCaption::SOURCE_AI,
            $user,
            $guidance !== '' ? $guidance : null,
        );
    }

    /**
     * A post of the plan (not an AI draft) that is not published yet: the caption is written before the boss
     * reviews the post.
     */
    public static function writable(ContentPlanItem $item): bool
    {
        return ! in_array($item->status, [ItemStatus::AiDraft, ItemStatus::Published], true);
    }

    /**
     * The posts of the month still being prepared that have no caption yet, in plan order.
     *
     * @return Collection<int, ContentPlanItem>
     */
    public static function missing(ContentPlan $plan): Collection
    {
        return $plan->items()
            ->with('plan.brand')
            ->whereIn('status', [ItemStatus::Planned, ItemStatus::NeedsChanges, ItemStatus::Approved])
            ->where(fn ($query) => $query->whereNull('caption')->orWhere('caption', ''))
            ->orderBy('publish_at')
            ->orderBy('position')
            ->get();
    }

    private static function pillarName(ContentPlanItem $item): ?string
    {
        $pillar = collect($item->plan->brand->pillars ?? [])->firstWhere('code', $item->pillar);

        return $pillar === null ? $item->pillar : trim($pillar['code'].' · '.($pillar['name'] ?? ''));
    }

    /**
     * The contact lines under the caption, labelled the way the brand writes them: Vietnamese
     * (Website, Hotline, Email, Địa chỉ) or English (Book now, Tel, Email, Address). Missing details are left out.
     *
     * @return array<string, string>
     */
    private static function signature(BrandProfile $brand): array
    {
        $labels = ['Book now' => $brand->website, 'Tel' => $brand->hotline, 'Email' => $brand->contact_email, 'Address' => $brand->address];

        if ($brand->signature_style === 'vi') {
            $labels = ['Website' => $brand->website, 'Hotline' => $brand->hotline, 'Email' => $brand->contact_email, 'Địa chỉ' => $brand->address];
        }

        return array_filter($labels, fn (?string $value): bool => filled($value));
    }
}
