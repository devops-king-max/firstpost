<?php

declare(strict_types=1);

namespace App\Actions\Overview;

use App\Actions\Approval\ListPendingApprovals;
use App\Actions\ContentPlan\Module\PlanImageReminder;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\SocialAccount\Status;
use App\Models\ContentPlanItem;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\User;
use App\Models\Workspace;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

/**
 * What a user has to act on in a workspace, one row per kind; a kind with nothing has no row. The Overview page
 * shows it and the daily digest email reads it too, so it takes no request and returns plain data. `can_act` says
 * whether this user may do the thing, not only see it.
 */
class ListThingsToActOn
{
    public const int FAILED_DAYS = 7;

    /**
     * @return list<array{kind: string, count: int, can_act: bool, channel: array{id: string, platform: string, name: string}|null, post_id: string|null, plan: array{brand: string, month: string}|null}>
     */
    public static function execute(Workspace $workspace, User $user): array
    {
        return array_values(array_filter([
            self::approvals($workspace, $user),
            self::disconnected($workspace, $user),
            self::failed($workspace),
            self::missingImages($workspace),
        ]));
    }

    /**
     * A reviewer gets the number of the Approvals menu; anyone else gets what the inbox lists as still waiting for
     * them, which they can follow but not decide.
     *
     * @return array<string, mixed>|null
     */
    private static function approvals(Workspace $workspace, User $user): ?array
    {
        if (ListPendingApprovals::isReviewer($workspace, $user)) {
            return self::row('approvals', ListPendingApprovals::countFor($workspace, $user), true);
        }

        $count = ListPendingApprovals::ideas($workspace)->where('approval_requested_by', $user->id)->count()
            + ListPendingApprovals::posts($workspace)->where('approval_requested_by', $user->id)->count()
            + ListPendingApprovals::planPosts($workspace, $user)->count();

        return self::row('approvals', $count, false);
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function disconnected(Workspace $workspace, User $user): ?array
    {
        $channels = $workspace->socialAccounts()->where('status', '!=', Status::Connected)->get();

        return self::row(
            'disconnected',
            $channels->count(),
            $user->can('manageAccounts', $workspace),
            channel: self::onlyChannel($channels->all()),
        );
    }

    /**
     * A failure is dated by the publication clock, which a later label or note never moves.
     *
     * @return array<string, mixed>|null
     */
    private static function failed(Workspace $workspace): ?array
    {
        $since = CarbonImmutable::now()->subDays(self::FAILED_DAYS);
        $ids = Post::query()
            ->where('workspace_id', $workspace->id)
            ->failed()
            ->where(fn (Builder $recent): Builder => $recent
                ->where('publication_updated_at', '>=', $since)
                ->orWhere(fn (Builder $legacy): Builder => $legacy
                    ->whereNull('publication_updated_at')
                    ->where('updated_at', '>=', $since)))
            ->pluck('id');

        return self::row('failed', $ids->count(), true, postId: $ids->count() === 1 ? $ids->first() : null);
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function missingImages(Workspace $workspace): ?array
    {
        $now = CarbonImmutable::now();
        $count = (int) data_get(PlanImageReminder::execute($workspace, $now), 'count', 0);

        if ($count === 0) {
            return null;
        }

        return self::row('missing_images', $count, true, plan: self::nearestPlanWithoutImage($workspace, $now));
    }

    /**
     * Where the nearest of those posts is edited: the reminder names its brand only, and the content plan page opens
     * by brand and month. The conditions are the reminder's.
     *
     * @return array{brand: string, month: string}|null
     */
    private static function nearestPlanWithoutImage(Workspace $workspace, CarbonImmutable $now): ?array
    {
        $item = ContentPlanItem::query()
            ->whereHas('plan', fn (Builder $plan): Builder => $plan->where('workspace_id', $workspace->id))
            ->whereNotIn('status', [ItemStatus::Published->value, ItemStatus::AiDraft->value])
            ->whereBetween('publish_at', [$now, $now->addDays(PlanImageReminder::DAYS_AHEAD)])
            ->whereDoesntHave('images')
            ->orderBy('publish_at')
            ->orderBy('position')
            ->with('plan')
            ->first();

        if ($item === null) {
            return null;
        }

        return [
            'brand' => $item->plan->brand_profile_id,
            'month' => $item->plan->month->format('Y-m'),
        ];
    }

    /**
     * The one channel a row is about, so it can be named and reconnected from the row.
     *
     * @param  array<int, SocialAccount>  $channels
     * @return array{id: string, platform: string, name: string}|null
     */
    private static function onlyChannel(array $channels): ?array
    {
        if (count($channels) !== 1) {
            return null;
        }

        $channel = head($channels);

        return [
            'id' => $channel->id,
            'platform' => $channel->platform->value,
            'name' => (string) $channel->accountDisplayName(),
        ];
    }

    /**
     * @param  array{id: string, platform: string, name: string}|null  $channel
     * @param  array{brand: string, month: string}|null  $plan
     * @return array<string, mixed>|null
     */
    private static function row(string $kind, int $count, bool $canAct, ?array $channel = null, ?string $postId = null, ?array $plan = null): ?array
    {
        if ($count === 0) {
            return null;
        }

        return [
            'kind' => $kind,
            'count' => $count,
            'can_act' => $canAct,
            'channel' => $channel,
            'post_id' => $postId,
            'plan' => $plan,
        ];
    }
}
