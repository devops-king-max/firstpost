<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Ai\Agents\MonthlyContentPlanner;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Asks the AI for a month of post ideas for a brand and adds them to the month's plan as
 * "Nháp AI" rows, one per free publishing slot of the brand's schedule, grouped in new weeks.
 * Rows already in the plan are never changed.
 */
class GenerateMonthlyIdeas
{
    public const int DEFAULT_COUNT = 8;

    private const int TIMEOUT_SECONDS = 300;

    private const int RECENT_TITLES = 40;

    private const array DAY_NAMES = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];

    /**
     * @return int the number of posts added
     */
    public static function execute(ContentPlan $plan, ?string $guidance = null): int
    {
        $brand = $plan->brand;
        $timezone = $brand->tz();
        $start = CarbonImmutable::parse($plan->month->format('Y-m-d'), $timezone)->startOfMonth();
        $end = $start->endOfMonth();
        $slots = self::freeSlots($plan, $start, $end);

        [$provider, $model] = self::model();

        $response = (new MonthlyContentPlanner([
            'brand' => $brand->name,
            'month_label' => 'tháng '.$start->format('n/Y'),
            'month_start' => $start->format('d/m/Y'),
            'month_end' => $end->format('d/m/Y'),
            'timezone' => $timezone,
            'profile' => [
                'Description' => $brand->description,
                'Services and products' => $brand->services,
                'Audience' => $brand->audience,
                'Tone of voice' => $brand->tone,
                'Never say or do' => $brand->taboos,
                'Hotline' => $brand->hotline,
                'Hashtags' => $brand->hashtags,
            ],
            'pillars' => $brand->pillars ?? [],
            'slots' => $slots->map(fn (CarbonImmutable $slot): string => self::DAY_NAMES[$slot->dayOfWeek].' '.$slot->format('d/m/Y H:i').' ('.$slot->format('Y-m-d H:i').')')->all(),
            'count' => self::DEFAULT_COUNT,
            'recent' => self::recentTitles($plan),
            'guidance' => $guidance,
        ]))->prompt(
            'Plan the posts of this month now.',
            provider: $provider,
            model: $model,
            timeout: self::TIMEOUT_SECONDS,
        );

        $weeks = self::parse((string) $response);

        return self::store($plan, $weeks, $start, $end, $timezone);
    }

    /**
     * Claude when it has a key, else the default text provider with its own default model.
     *
     * @return array{0: string, 1: string|null}
     */
    public static function model(): array
    {
        $provider = (string) config('ai.content_ideas_provider');

        if (blank(config("ai.providers.{$provider}.key"))) {
            return [(string) config('ai.default'), null];
        }

        return [$provider, transform(config('ai.content_ideas_model'), fn (string $model): string => $model)];
    }

    /**
     * The brand's weekly publishing times in the month, minus the times a post already takes.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public static function freeSlots(ContentPlan $plan, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        $taken = $plan->items()->whereNotNull('publish_at')->pluck('publish_at')
            ->map(fn ($at): string => CarbonImmutable::parse($at)->setTimezone($start->timezone)->format('Y-m-d H:i'))
            ->all();

        $slots = collect();

        foreach ($plan->brand->default_schedule ?? [] as $entry) {
            [$hour, $minute] = array_map('intval', explode(':', (string) $entry['time']));

            for ($day = $start; $day->lte($end); $day = $day->addDay()) {
                if ($day->dayOfWeek === (int) $entry['day']) {
                    $slot = $day->setTime($hour, $minute);

                    if (! in_array($slot->format('Y-m-d H:i'), $taken, true)) {
                        $slots->push($slot);
                    }
                }
            }
        }

        return $slots->sortBy(fn (CarbonImmutable $slot): int => $slot->getTimestamp())->values();
    }

    /**
     * @return list<string>
     */
    private static function recentTitles(ContentPlan $plan): array
    {
        return ContentPlanItem::query()
            ->whereIn('content_plan_id', ContentPlan::query()->where('brand_profile_id', $plan->brand_profile_id)->select('id'))
            ->whereNotNull('hook')
            ->latest('publish_at')
            ->limit(self::RECENT_TITLES)
            ->pluck('hook')
            ->map(fn (string $hook): string => Str::limit(Str::squish($hook), 160))
            ->all();
    }

    /**
     * Reads the JSON answer, tolerating a Markdown fence or text around it.
     *
     * @return list<array{theme: string, posts: list<array<string, mixed>>}>
     */
    public static function parse(string $answer): array
    {
        $start = strpos($answer, '{');
        $end = strrpos($answer, '}');
        $data = $start !== false && $end !== false ? json_decode(substr($answer, $start, $end - $start + 1), true) : null;

        if (! is_array($data) || ! is_array($data['weeks'] ?? null)) {
            throw new RuntimeException(__('content_plans.ai.bad_answer'));
        }

        return collect($data['weeks'])
            ->filter(fn ($week): bool => is_array($week) && is_array($week['posts'] ?? null))
            ->map(fn (array $week): array => [
                'theme' => Str::limit(Str::squish((string) ($week['theme'] ?? '')), 200, ''),
                'posts' => array_values(array_filter($week['posts'], 'is_array')),
            ])
            ->values()
            ->all();
    }

    /**
     * @param  list<array{theme: string, posts: list<array<string, mixed>>}>  $weeks
     */
    private static function store(ContentPlan $plan, array $weeks, CarbonImmutable $start, CarbonImmutable $end, string $timezone): int
    {
        $pillars = collect($plan->brand->pillars ?? [])->pluck('code')->all();
        $text = fn (mixed $value, int $limit = 2000): ?string => filled(is_string($value) ? trim($value) : null) ? Str::limit(trim((string) $value), $limit, '') : null;

        return DB::transaction(function () use ($plan, $weeks, $start, $end, $timezone, $pillars, $text): int {
            $weekPosition = (int) $plan->weeks()->max('position');
            $added = 0;

            foreach ($weeks as $week) {
                $posts = collect($week['posts'])
                    ->filter(fn (array $post): bool => filled($post['hook'] ?? null) || filled($post['angle'] ?? null))
                    ->map(function (array $post) use ($timezone, $start, $end): array {
                        $post['publish_at'] = self::publishAt($post, $timezone, $start, $end);

                        return $post;
                    })
                    ->sortBy(fn (array $post): int => $post['publish_at']?->getTimestamp() ?? PHP_INT_MAX)
                    ->values();

                if ($posts->isEmpty()) {
                    continue;
                }

                $dated = $posts->pluck('publish_at')->filter();
                $range = $dated->isEmpty() ? '' : '  ·  '.$dated->first()->format('d').'–'.$dated->last()->format('d/m');
                $label = 'TUẦN '.(++$weekPosition).$range.(filled($week['theme']) ? '  ·  '.Str::upper($week['theme']) : '').'  — Nháp AI';

                $planWeek = $plan->weeks()->create(['label' => Str::limit($label, 500, ''), 'position' => $weekPosition]);

                foreach ($posts as $position => $post) {
                    $plan->items()->create([
                        'content_plan_week_id' => $planWeek->id,
                        'position' => $position + 1,
                        'code' => $plan->nextCode(),
                        'status' => ItemStatus::AiDraft,
                        'publish_at' => $post['publish_at']?->utc(),
                        'pillar' => in_array($post['pillar'] ?? null, $pillars, true) ? $post['pillar'] : null,
                        'angle' => $text($post['angle'] ?? null, 500),
                        'hook' => $text($post['hook'] ?? null, 500),
                        'image_text' => $text($post['image_text'] ?? null, 500),
                        'caption_points' => $text($post['caption_points'] ?? null),
                        'cta' => $text($post['cta'] ?? null, 500),
                        'why_now' => $text($post['why_now'] ?? null),
                        'notes' => $text($post['notes'] ?? null),
                    ]);
                    $added++;
                }
            }

            return $added;
        });
    }

    /**
     * @param  array<string, mixed>  $post
     */
    private static function publishAt(array $post, string $timezone, CarbonImmutable $start, CarbonImmutable $end): ?CarbonImmutable
    {
        $date = (string) ($post['date'] ?? '');
        $time = preg_match('/^\d{1,2}:\d{2}$/', (string) ($post['time'] ?? '')) ? (string) $post['time'] : '20:00';

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }

        try {
            $at = CarbonImmutable::createFromFormat('Y-m-d H:i', "{$date} {$time}", $timezone);
        } catch (\Throwable) {
            return null;
        }

        return $at !== null && $at->betweenIncluded($start, $end) ? $at : null;
    }
}
