<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Actions\ContentPlan\Occasion\ListMonthOccasions;
use App\Ai\Agents\MonthlyTopicSuggester;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Asks the AI which topics the brand could cover in a month. Nothing is saved: the planner picks
 * some of them, and they are passed on as guidance when the month's table is generated.
 */
class SuggestMonthlyTopics
{
    public const int COUNT = 8;

    /**
     * @return list<array{title: string, pillar: string, reason: string}>
     */
    public static function execute(BrandProfile $brand, string $month, ?string $guidance = null): array
    {
        $start = CarbonImmutable::parse($month.'-01', $brand->tz())->startOfMonth();
        [$provider, $model] = GenerateMonthlyIdeas::model();

        $response = (new MonthlyTopicSuggester([
            'brand' => $brand->name,
            'month_label' => 'tháng '.$start->format('n/Y'),
            'month_start' => $start->format('d/m/Y'),
            'month_end' => $start->endOfMonth()->format('d/m/Y'),
            'profile' => [
                'Description' => $brand->description,
                'Services and products' => $brand->services,
                'Audience' => $brand->audience,
                'Tone of voice' => $brand->tone,
                'Never say or do' => $brand->taboos,
            ],
            'pillars' => $brand->pillars ?? [],
            'count' => self::COUNT,
            'recent' => ContentPlanItem::query()
                ->whereIn('content_plan_id', ContentPlan::query()->where('brand_profile_id', $brand->id)->select('id'))
                ->whereNotNull('hook')->latest('publish_at')->limit(30)->pluck('hook')
                ->map(fn (string $hook): string => Str::limit(Str::squish($hook), 160))->all(),
            'guidance' => $guidance,
            'occasions' => ListMonthOccasions::execute($brand, $start, 'vi')->all(),
        ]))->prompt('Propose the topics of this month now.', provider: $provider, model: $model, timeout: 120);

        return self::parse((string) $response);
    }

    /**
     * @return list<array{title: string, pillar: string, reason: string}>
     */
    public static function parse(string $answer): array
    {
        $start = strpos($answer, '{');
        $end = strrpos($answer, '}');
        $data = $start !== false && $end !== false ? json_decode(substr($answer, $start, $end - $start + 1), true) : null;

        $topics = collect(is_array($data) ? ($data['topics'] ?? []) : [])
            ->filter(fn ($topic): bool => is_array($topic) && filled($topic['title'] ?? null))
            ->map(fn (array $topic): array => [
                'title' => Str::limit(Str::squish((string) $topic['title']), 200, ''),
                'pillar' => Str::limit(Str::squish((string) ($topic['pillar'] ?? '')), 20, ''),
                'reason' => Str::limit(Str::squish((string) ($topic['reason'] ?? '')), 300, ''),
            ])
            ->values()
            ->all();

        throw_if($topics === [], RuntimeException::class, __('content_plans.ai.bad_answer'));

        return $topics;
    }
}
