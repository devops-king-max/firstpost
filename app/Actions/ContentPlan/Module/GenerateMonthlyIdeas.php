<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Actions\ContentPlan\Occasion\ListMonthOccasions;
use App\Ai\Agents\MonthlyContentPlanner;
use App\Enums\ContentPlan\ItemStatus;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanWeek;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Asks the AI for a month of post ideas for a brand and adds them to the month's plan as
 * "Nháp AI" proposals, one per open publishing slot of the brand's schedule. A slot whose post has
 * nothing made for it yet is open again, so another idea can be proposed for it; the team picks one
 * before it goes into the plan. Rows already in the plan are never changed here.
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
        $slots = self::openSlots($plan, $start, $end);

        if (self::isFull($plan, $slots)) {
            throw new RuntimeException(__('content_plans.ai.full'));
        }

        $weeks = self::ask($plan, $slots, self::DEFAULT_COUNT, $guidance);

        return self::store($plan, $weeks, $start, $end, $timezone, $slots);
    }

    /**
     * The publishing times ideas can be proposed for: every one of the schedule, except those whose post
     * already has its caption or images, or went to the boss.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public static function openSlots(ContentPlan $plan, CarbonImmutable $start, CarbonImmutable $end): Collection
    {
        $locked = $plan->items()->whereNotNull('publish_at')->get()
            ->reject(fn (ContentPlanItem $item): bool => ReplaceContentPlanIdea::replaceable($item));

        return self::slotsWithout($plan, $start, $end, $locked->pluck('publish_at'));
    }

    /**
     * Whether the brand has a weekly schedule and none of its times in the month is open.
     *
     * @param  Collection<int, CarbonImmutable>  $freeSlots
     */
    public static function isFull(ContentPlan $plan, Collection $freeSlots): bool
    {
        return filled($plan->brand->default_schedule) && $freeSlots->isEmpty();
    }

    /**
     * Asks the AI for posts in the given publishing times.
     *
     * @param  Collection<int, CarbonImmutable>  $slots
     * @return list<array{theme: string, posts: list<array<string, mixed>>}>
     */
    public static function ask(ContentPlan $plan, Collection $slots, int $count, ?string $guidance): array
    {
        $brand = $plan->brand;
        $timezone = $brand->tz();
        $start = CarbonImmutable::parse($plan->month->format('Y-m-d'), $timezone)->startOfMonth();

        [$provider, $model] = self::model();

        $response = (new MonthlyContentPlanner([
            'brand' => $brand->name,
            'month_label' => 'tháng '.$start->format('n/Y'),
            'month_start' => $start->format('d/m/Y'),
            'month_end' => $start->endOfMonth()->format('d/m/Y'),
            'timezone' => $timezone,
            'profile' => self::profile($brand),
            'pillars' => $brand->pillars ?? [],
            'slots' => $slots->map(fn (CarbonImmutable $slot): string => self::slotLabel($slot))->all(),
            'count' => $count,
            'recent' => self::recentTitles($plan),
            'occasions' => ListMonthOccasions::execute($brand, $start, 'vi')->all(),
            'guidance' => $guidance,
        ]))->prompt(
            'Plan the posts of this month now.',
            provider: $provider,
            model: $model,
            timeout: self::TIMEOUT_SECONDS,
        );

        return self::parse((string) $response);
    }

    /**
     * The brand profile fields an AI prompt receives.
     *
     * @return array<string, string|null>
     */
    public static function profile(BrandProfile $brand): array
    {
        return [
            'Description' => $brand->description,
            'Services and products' => $brand->services,
            'Audience' => $brand->audience,
            'Tone of voice' => $brand->tone,
            'Never say or do' => $brand->taboos,
            'Hotline' => $brand->hotline,
            'Hashtags' => $brand->hashtags,
        ];
    }

    /** A publishing time as the prompts name it: weekday, local date and time, then the same for the JSON answer. */
    public static function slotLabel(CarbonImmutable $slot): string
    {
        return self::DAY_NAMES[$slot->dayOfWeek].' '.$slot->format('d/m/Y H:i').' ('.$slot->format('Y-m-d H:i').')';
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
        return self::slotsWithout($plan, $start, $end, $plan->items()->whereNotNull('publish_at')->pluck('publish_at'));
    }

    /**
     * @param  Collection<int, mixed>  $takenTimes
     * @return Collection<int, CarbonImmutable>
     */
    private static function slotsWithout(ContentPlan $plan, CarbonImmutable $start, CarbonImmutable $end, Collection $takenTimes): Collection
    {
        $taken = $takenTimes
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
     * One post per publishing time: a post the AI put on a taken time, or outside the schedule, moves to the
     * nearest free time, and is left out when none is left.
     *
     * @param  list<array{theme: string, posts: list<array<string, mixed>>}>  $weeks
     * @param  Collection<int, CarbonImmutable>  $slots
     * @param  array<string, mixed>  $extra  columns every stored post gets besides what the AI answered
     * @param  ContentPlanWeek|null  $into  the week the posts join, after its own; without it each week of the answer is a new one
     */
    public static function store(ContentPlan $plan, array $weeks, CarbonImmutable $start, CarbonImmutable $end, string $timezone, Collection $slots, array $extra = [], ?ContentPlanWeek $into = null): int
    {
        $weeks = self::oneBySlot($plan, $weeks, $start, $end, $timezone, $slots);
        $pillars = collect($plan->brand->pillars ?? [])->pluck('code')->all();
        $text = fn (mixed $value, int $limit = 2000): ?string => filled(is_string($value) ? trim($value) : null) ? Str::limit(trim((string) $value), $limit, '') : null;

        return DB::transaction(function () use ($plan, $weeks, $pillars, $text, $extra, $into): int {
            $weekPosition = (int) $plan->weeks()->max('position');
            $added = 0;

            foreach ($weeks as $week) {
                $posts = collect($week['posts'])
                    ->filter(fn (array $post): bool => filled($post['hook'] ?? null) || filled($post['angle'] ?? null))
                    ->sortBy(fn (array $post): int => $post['publish_at']?->getTimestamp() ?? PHP_INT_MAX)
                    ->values();

                if ($posts->isEmpty()) {
                    continue;
                }

                $planWeek = $into;

                if ($planWeek === null) {
                    $dated = $posts->pluck('publish_at')->filter();
                    $range = $dated->isEmpty() ? '' : '  ·  '.$dated->first()->format('d').'–'.$dated->last()->format('d/m');
                    $label = 'TUẦN '.(++$weekPosition).$range.(filled($week['theme']) ? '  ·  '.Str::upper($week['theme']) : '').'  — Nháp AI';

                    $planWeek = $plan->weeks()->create(['label' => Str::limit($label, 500, ''), 'position' => $weekPosition]);
                }

                $lastPosition = (int) $planWeek->items()->max('position');

                foreach ($posts as $position => $post) {
                    $plan->items()->create([
                        'content_plan_week_id' => $planWeek->id,
                        'position' => $lastPosition + $position + 1,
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
                        ...$extra,
                    ]);
                    $added++;
                }
            }

            return $added;
        });
    }

    /**
     * Gives every post of the answer its publishing time, never one another post has.
     *
     * @param  list<array{theme: string, posts: list<array<string, mixed>>}>  $weeks
     * @param  Collection<int, CarbonImmutable>  $slots
     * @return list<array{theme: string, posts: list<array<string, mixed>>}>
     */
    private static function oneBySlot(ContentPlan $plan, array $weeks, CarbonImmutable $start, CarbonImmutable $end, string $timezone, Collection $slots): array
    {
        $scheduled = filled($plan->brand->default_schedule);
        $free = $slots->keyBy(fn (CarbonImmutable $slot): string => $slot->format('Y-m-d H:i'));
        $used = [];

        foreach ($weeks as $w => $week) {
            $posts = [];

            foreach ($week['posts'] as $post) {
                $at = self::publishAt($post, $timezone, $start, $end);

                if ($at === null) {
                    $posts[] = [...$post, 'publish_at' => null];

                    continue;
                }

                $key = $at->format('Y-m-d H:i');

                if ($scheduled && ! $free->has($key)) {
                    $at = $free->sortBy(fn (CarbonImmutable $slot): int => abs($slot->getTimestamp() - $at->getTimestamp()))->first();

                    if ($at === null) {
                        continue;
                    }

                    $key = $at->format('Y-m-d H:i');
                }

                if (isset($used[$key])) {
                    continue;
                }

                $used[$key] = true;
                $free->forget($key);
                $posts[] = [...$post, 'publish_at' => $at];
            }

            $weeks[$w]['posts'] = $posts;
        }

        return $weeks;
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
