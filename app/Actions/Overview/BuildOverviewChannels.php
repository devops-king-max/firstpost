<?php

declare(strict_types=1);

namespace App\Actions\Overview;

use App\Actions\SocialAccount\BuildPostingGoalProgress;
use App\Actions\SocialAccount\ListWorkspaceChannels;
use App\Enums\SocialAccount\Status;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Timezone;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * One row per channel of the workspace, in the sidebar order, without the slower engagement numbers.
 */
class BuildOverviewChannels
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function execute(Workspace $workspace, User $user): array
    {
        $channels = ListWorkspaceChannels::query($workspace)->get();
        $progress = BuildPostingGoalProgress::forChannels($channels, $user->week_starts_on);
        $scheduledUntil = GetChannelScheduledUntil::forChannels($channels, Timezone::normalize($user->timezone));
        $nextPosts = self::nextPosts($channels);

        return $channels->map(fn (SocialAccount $channel): array => [
            'id' => $channel->id,
            'platform' => $channel->platform->value,
            'name' => (string) $channel->accountDisplayName(),
            'avatar_url' => $channel->avatar_url,
            'connected' => $channel->status === Status::Connected,
            'posting_goal' => $channel->posting_goal,
            'sent_this_week' => data_get($progress, "{$channel->id}.sent_this_week", 0),
            'next_post_at' => data_get($nextPosts, $channel->id),
            'scheduled_until' => data_get($scheduledUntil, $channel->id),
        ])->values()->all();
    }

    /**
     * @param  Collection<int, SocialAccount>  $channels
     * @return array<string, string>
     */
    private static function nextPosts(Collection $channels): array
    {
        return Post::query()
            ->whereIn('social_account_id', $channels->pluck('id'))
            ->scheduled()
            ->where('scheduled_at', '>', CarbonImmutable::now())
            ->orderBy('scheduled_at')
            ->get(['social_account_id', 'scheduled_at'])
            ->unique('social_account_id')
            ->mapWithKeys(fn (Post $post): array => [$post->social_account_id => $post->scheduled_at->toIso8601String()])
            ->all();
    }
}
