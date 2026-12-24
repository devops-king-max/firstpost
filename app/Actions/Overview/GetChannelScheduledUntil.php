<?php

declare(strict_types=1);

namespace App\Actions\Overview;

use App\Enums\ContentPlan\ItemStatus;
use App\Models\ContentPlanItem;
use App\Models\Post;
use App\Models\SocialAccount;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * The day, in the viewer's zone, of the last post each channel has coming: a scheduled post, or a planned content
 * plan post. AI proposals nobody picked, published, failed and kept-off-the-calendar plan posts are not coming.
 */
class GetChannelScheduledUntil
{
    /**
     * Keyed by channel id; a channel with nothing coming is absent.
     *
     * @param  Collection<int, SocialAccount>  $channels
     * @return array<string, string>
     */
    public static function forChannels(Collection $channels, string $timezone): array
    {
        $ids = $channels->pluck('id')->all();
        $now = CarbonImmutable::now();

        $scheduled = Post::query()
            ->whereIn('social_account_id', $ids)
            ->scheduled()
            ->where('scheduled_at', '>', $now)
            ->get(['social_account_id', 'scheduled_at'])
            ->toBase()
            ->map(fn (Post $post): array => ['channel' => $post->social_account_id, 'at' => $post->scheduled_at]);

        $planned = ContentPlanItem::query()
            ->join('content_plans', 'content_plans.id', '=', 'content_plan_items.content_plan_id')
            ->join('brand_profiles', 'brand_profiles.id', '=', 'content_plans.brand_profile_id')
            ->whereIn('brand_profiles.social_account_id', $ids)
            ->whereNotIn('content_plan_items.status', [ItemStatus::AiDraft->value, ItemStatus::Published->value, ItemStatus::Failed->value])
            ->where('content_plan_items.keep_off_calendar', false)
            ->where('content_plan_items.publish_at', '>', $now)
            ->get(['brand_profiles.social_account_id', 'content_plan_items.publish_at'])
            ->toBase()
            ->map(fn (ContentPlanItem $item): array => ['channel' => $item->getAttribute('social_account_id'), 'at' => $item->publish_at]);

        return $scheduled->concat($planned)
            ->groupBy('channel')
            ->map(fn (Collection $coming): string => CarbonImmutable::instance($coming->max('at'))->setTimezone($timezone)->toDateString())
            ->all();
    }
}
