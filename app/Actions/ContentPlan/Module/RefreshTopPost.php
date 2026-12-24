<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module;

use App\Ai\Agents\TopPostRefresher;
use App\Enums\ContentPlan\ItemStatus;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Models\AnalyticsPublication;
use App\Models\BrandProfile;
use App\Models\ContentPlan;
use App\Models\ContentPlanItem;
use App\Models\ContentPlanWeek;
use App\Services\Social\ContentSanitizer;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Turns a post that did well into a new idea of its brand's content plan, in the next open publishing time.
 * The idea is an AI draft like any other: nothing is scheduled or published here.
 */
class RefreshTopPost
{
    /**
     * The request waits for the AI, and nginx drops it after 120 s (fastcgi_read_timeout in docker/nginx.conf),
     * so the call gives up first and the writer gets an answer instead of a 504 and a draft they never saw.
     */
    public const int AI_TIMEOUT_SECONDS = 100;

    /** Longer than the AI call, so the lock never lapses while an answer is still on its way. */
    private const int LOCK_SECONDS = self::AI_TIMEOUT_SECONDS + 30;

    public static function execute(AnalyticsPublication $publication): ContentPlanItem
    {
        $brand = self::brand($publication);

        if ($brand === null) {
            throw new InvalidContentPlanException(__('post_refresh.errors.no_brand'));
        }

        // one refresh per brand at a time, so two clicks never take the same publishing time
        $lock = Cache::lock("top-post-refresh:{$brand->id}", self::LOCK_SECONDS);

        if (! $lock->get()) {
            throw new InvalidContentPlanException(__('post_refresh.errors.busy'));
        }

        try {
            return self::refresh($publication, $brand);
        } finally {
            $lock->release();
        }
    }

    public static function existingItem(AnalyticsPublication $publication): ?ContentPlanItem
    {
        return ContentPlanItem::query()->with('plan')->where('source_publication_id', $publication->id)->first();
    }

    /** The content plan page of the month an item belongs to. */
    public static function planUrl(ContentPlanItem $item): string
    {
        return route('app.content-plans.index', [
            'brand' => $item->plan->brand_profile_id,
            'month' => $item->plan->month->format('Y-m'),
        ]);
    }

    private static function refresh(AnalyticsPublication $publication, BrandProfile $brand): ContentPlanItem
    {
        $existing = self::existingItem($publication);

        if ($existing !== null) {
            throw new InvalidContentPlanException(__('post_refresh.errors.already', ['code' => $existing->code]));
        }

        $text = self::sourceText($publication->post?->content, $publication->excerpt);

        if (blank($text)) {
            throw new InvalidContentPlanException(__('post_refresh.errors.no_text'));
        }

        [$plan, $slot] = self::firstOpenTime($brand);
        $answer = self::ask($publication, $text, $plan, $slot);

        return self::store($publication, $brand, $answer);
    }

    /**
     * What the old post said: the post's own content when it was written here, else the network's excerpt.
     * The prompt fences it in old_post tags, so none of its own may close the fence.
     */
    public static function sourceText(?string $content, ?string $excerpt): string
    {
        $text = (string) $excerpt;

        if (filled($content)) {
            $text = app(ContentSanitizer::class)->plainText($content);
        }

        // repeated, so removing one tag never leaves another one put together from its halves
        do {
            $text = (string) preg_replace('/<\s*\/?\s*old_post\b[^>]*>/i', '', $text, -1, $removed);
        } while ($removed > 0);

        return trim($text);
    }

    private static function brand(AnalyticsPublication $publication): ?BrandProfile
    {
        if ($publication->social_account_id === null) {
            return null;
        }

        return BrandProfile::query()
            ->where('workspace_id', $publication->workspace_id)
            ->where('social_account_id', $publication->social_account_id)
            ->oldest()
            ->first();
    }

    /**
     * The first publishing time from now on that no post takes, in this month's plan, else next month's.
     * A month without a plan yet gets one, saved only once there is an idea to put in it.
     *
     * @return array{0: ContentPlan, 1: CarbonImmutable}
     */
    private static function firstOpenTime(BrandProfile $brand): array
    {
        $now = CarbonImmutable::now($brand->tz());

        foreach ([$now->startOfMonth(), $now->startOfMonth()->addMonth()] as $month) {
            $plan = $brand->contentPlans()->whereDate('month', $month->toDateString())->first() ?? new ContentPlan([
                'workspace_id' => $brand->workspace_id,
                'brand_profile_id' => $brand->id,
                'month' => $month->toDateString(),
            ]);
            $plan->setRelation('brand', $brand);

            $slot = GenerateMonthlyIdeas::freeSlots($plan, $month, $month->endOfMonth())
                ->first(fn (CarbonImmutable $slot): bool => $slot->isAfter($now));

            if ($slot !== null) {
                return [$plan, $slot];
            }
        }

        throw new InvalidContentPlanException(__('post_refresh.errors.no_slot'));
    }

    /**
     * The AI's one post and the theme it gave its week.
     *
     * @return array{theme: string, post: array<string, mixed>}
     */
    private static function ask(AnalyticsPublication $publication, string $text, ContentPlan $plan, CarbonImmutable $slot): array
    {
        $brand = $plan->brand;
        [$provider, $model] = GenerateMonthlyIdeas::model();

        $response = (new TopPostRefresher([
            'brand' => $brand->name,
            'profile' => GenerateMonthlyIdeas::profile($brand),
            'pillars' => $brand->pillars ?? [],
            'slot' => GenerateMonthlyIdeas::slotLabel($slot),
            'date' => $slot->format('Y-m-d'),
            'time' => $slot->format('H:i'),
            'timezone' => $brand->tz(),
            'old_text' => $text,
            'format' => $publication->content_type?->value,
            'published_at' => transform(
                $publication->provider_published_at,
                fn (CarbonImmutable $at): string => $at->setTimezone($brand->tz())->format('d/m/Y H:i'),
                '(unknown)',
            ),
            'numbers' => self::numbers($publication),
        ]))->prompt(
            'Plan the new post now.',
            provider: $provider,
            model: $model,
            timeout: self::AI_TIMEOUT_SECONDS,
        );

        try {
            $weeks = GenerateMonthlyIdeas::parse((string) $response);
        } catch (RuntimeException $exception) {
            report($exception);

            throw new InvalidContentPlanException(__('post_refresh.errors.failed'));
        }

        foreach ($weeks as $week) {
            foreach ($week['posts'] as $post) {
                $hook = data_get($post, 'hook');

                if (! is_string($hook) || blank($hook)) {
                    continue;
                }

                return ['theme' => $week['theme'], 'post' => $post];
            }
        }

        throw new InvalidContentPlanException(__('post_refresh.errors.failed'));
    }

    /**
     * The chosen time wins over whatever the AI answered, and the idea says where it comes from.
     *
     * @param  array<string, mixed>  $post
     * @return array<string, mixed>
     */
    private static function placed(array $post, AnalyticsPublication $publication, CarbonImmutable $slot): array
    {
        $whyNow = [__('post_refresh.why_now', [], 'vi'), data_get($post, 'why_now')];
        $notes = [
            // first, so trimming a long answer never cuts the link
            transform($publication->permalink, fn (string $url): string => __('post_refresh.old_post', ['url' => $url], 'vi')),
            data_get($post, 'notes'),
        ];

        return [
            ...$post,
            'date' => $slot->format('Y-m-d'),
            'time' => $slot->format('H:i'),
            'why_now' => collect($whyNow)->filter(fn (mixed $line): bool => is_string($line) && filled($line))->implode("\n"),
            'notes' => collect($notes)->filter(fn (mixed $line): bool => is_string($line) && filled($line))->implode("\n"),
        ];
    }

    /**
     * The plan and the time are read again: while the AI was writing, someone may have taken the time or
     * created the month's plan.
     *
     * @param  array{theme: string, post: array<string, mixed>}  $answer
     */
    private static function store(AnalyticsPublication $publication, BrandProfile $brand, array $answer): ContentPlanItem
    {
        return DB::transaction(function () use ($publication, $brand, $answer): ContentPlanItem {
            // the schedule too may have changed meanwhile
            $brand->refresh();
            [$plan, $slot] = self::firstOpenTime($brand);

            if (! $plan->exists) {
                $plan = ContentPlan::query()->firstOrCreate(
                    ['brand_profile_id' => $brand->id, 'month' => $plan->month->format('Y-m-d')],
                    ['workspace_id' => $brand->workspace_id],
                );
                $plan->setRelation('brand', $brand);
            }

            $start = CarbonImmutable::parse($plan->month->format('Y-m-d'), $brand->tz())->startOfMonth();
            $post = self::placed($answer['post'], $publication, $slot);

            GenerateMonthlyIdeas::store(
                $plan,
                [['theme' => $answer['theme'], 'posts' => [$post]]],
                $start,
                $start->endOfMonth(),
                $brand->tz(),
                collect([$slot]),
                ['source_publication_id' => $publication->id],
                self::weekFor($plan, $slot, $answer['theme']),
            );

            return $plan->items()->with('plan')->where('source_publication_id', $publication->id)->firstOrFail();
        });
    }

    /**
     * The plan's week holding posts of the slot's calendar week (a week of real posts before one of proposals),
     * else a new one put before the first week that comes later. Week rows carry no date: their posts do.
     */
    private static function weekFor(ContentPlan $plan, CarbonImmutable $slot, string $theme): ContentPlanWeek
    {
        $timezone = $plan->brand->tz();
        $monday = $slot->startOfWeek(CarbonInterface::MONDAY);
        $dated = $plan->items()->whereNotNull('content_plan_week_id')->whereNotNull('publish_at')->get();

        $neighbour = $dated
            ->filter(fn (ContentPlanItem $item): bool => $item->publish_at->setTimezone($timezone)->startOfWeek(CarbonInterface::MONDAY)->equalTo($monday))
            ->sortBy(fn (ContentPlanItem $item): bool => $item->status === ItemStatus::AiDraft)
            ->first();

        if ($neighbour !== null) {
            return $plan->weeks()->findOrFail($neighbour->content_plan_week_id);
        }

        $laterWeekIds = $dated->filter(fn (ContentPlanItem $item): bool => $item->publish_at->isAfter($slot))->pluck('content_plan_week_id');
        $next = $plan->weeks()->whereKey($laterWeekIds->all())->first();
        $position = (int) $plan->weeks()->max('position') + 1;

        if ($next !== null) {
            $position = $next->position;
            $plan->weeks()->where('position', '>=', $position)->increment('position');
        }

        // dated by its days, not numbered: a week put between two others has no number of its own
        $label = 'TUẦN '.$monday->format('d/m').'–'.$monday->addDays(6)->format('d/m');

        if (filled($theme)) {
            $label .= '  ·  '.Str::upper($theme);
        }

        return $plan->weeks()->create(['label' => Str::limit("{$label}  — Nháp AI", 500, ''), 'position' => $position]);
    }

    /**
     * @return array<string, int>
     */
    private static function numbers(AnalyticsPublication $publication): array
    {
        $snapshot = $publication->dailySnapshots()->latest('date')->first();

        return collect([
            'Views' => $snapshot?->impressions_count,
            'Reach' => $snapshot?->reach_count,
            'Reactions' => $snapshot?->reactions_count,
            'Comments' => $snapshot?->comments_count,
            'Shares' => $snapshot?->shares_count,
            'Clicks' => data_get($snapshot?->metrics, 'clicks.value'),
            'Interactions' => $snapshot?->engagement_count,
        ])->filter(fn (mixed $value): bool => $value !== null)->map(fn (mixed $value): int => (int) $value)->all();
    }
}
