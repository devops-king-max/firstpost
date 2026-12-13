<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanItem;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The team turns down one idea: the AI proposes another for the same publishing time.
 * Only ideas nothing has been made for yet (no caption, no images, not sent to the boss).
 */
class ReplaceContentPlanIdea
{
    private const array FIELDS = ['angle' => 500, 'hook' => 500, 'image_text' => 500, 'caption_points' => 2000, 'cta' => 500, 'why_now' => 2000, 'notes' => 2000];

    public static function replaceable(ContentPlanItem $item): bool
    {
        return in_array($item->status, [ItemStatus::AiDraft, ItemStatus::Planned], true)
            && blank($item->caption)
            && $item->images()->doesntExist();
    }

    public static function execute(ContentPlanItem $item): ContentPlanItem
    {
        if (! self::replaceable($item)) {
            throw new RuntimeException(__('content_plans.ai.not_replaceable'));
        }

        $plan = $item->plan;
        $slot = $item->publish_at?->setTimezone($plan->brand->tz());
        $guidance = "The team rejected the idea \"{$item->hook}\". Propose one clearly different topic for the same publishing time.";

        $post = collect(GenerateMonthlyIdeas::ask($plan, collect($slot ? [$slot] : []), 1, $guidance))
            ->flatMap(fn (array $week): array => $week['posts'])
            ->first(fn (array $post): bool => filled($post['hook'] ?? null));

        if ($post === null) {
            throw new RuntimeException(__('content_plans.ai.bad_answer'));
        }

        $values = collect(self::FIELDS)
            ->map(fn (int $limit, string $field): ?string => filled($post[$field] ?? null) && is_string($post[$field]) ? Str::limit(trim($post[$field]), $limit, '') : null)
            ->all();

        if (in_array($post['pillar'] ?? null, collect($plan->brand->pillars ?? [])->pluck('code')->all(), true)) {
            $values['pillar'] = $post['pillar'];
        }

        $item->update($values);

        return $item;
    }
}
