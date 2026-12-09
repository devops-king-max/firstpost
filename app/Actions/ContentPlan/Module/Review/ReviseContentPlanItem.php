<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Review;

use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Ai\Agents\ContentPlanItemReviser;
use App\Models\ContentPlanItem;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Asks the AI for a new version of a post that follows the boss's feedback. Nothing is saved:
 * the planner reviews the proposal and saves it themselves.
 */
class ReviseContentPlanItem
{
    public const array FIELDS = ['angle', 'hook', 'image_text', 'caption_points', 'cta', 'why_now', 'notes'];

    private const int TIMEOUT_SECONDS = 120;

    /**
     * @return array<string, string>
     */
    public static function execute(ContentPlanItem $item, ?string $feedback = null): array
    {
        $feedback = trim((string) ($feedback ?? $item->boss_feedback));

        if ($feedback === '') {
            throw new RuntimeException(__('content_plans.review.no_feedback_to_follow'));
        }

        $brand = $item->plan->brand;
        [$provider, $model] = GenerateMonthlyIdeas::model();

        $response = (new ContentPlanItemReviser([
            'brand' => $brand->name,
            'profile' => [
                'Description' => $brand->description,
                'Services and products' => $brand->services,
                'Audience' => $brand->audience,
                'Tone of voice' => $brand->tone,
                'Never say or do' => $brand->taboos,
            ],
            'post' => [
                'Pillar' => $item->pillar,
                'Angle' => $item->angle,
                'Hook' => $item->hook,
                'Text on the image' => $item->image_text,
                'Key points of the caption' => $item->caption_points,
                'Call to action' => $item->cta,
                'Why now' => $item->why_now,
                'Notes' => $item->notes,
            ],
            'feedback' => $feedback,
        ]))->prompt('Rewrite the post now.', provider: $provider, model: $model, timeout: self::TIMEOUT_SECONDS);

        $answer = (string) $response;
        $start = strpos($answer, '{');
        $end = strrpos($answer, '}');
        $data = $start !== false && $end !== false ? json_decode(substr($answer, $start, $end - $start + 1), true) : null;

        if (! is_array($data)) {
            throw new RuntimeException(__('content_plans.ai.bad_answer'));
        }

        return collect(self::FIELDS)
            ->mapWithKeys(fn (string $field): array => [$field => Str::limit(trim((string) ($data[$field] ?? $item->{$field} ?? '')), 2000, '')])
            ->all();
    }
}
