<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Actions\Approval\ListPendingApprovals;
use App\Actions\Overview\BuildOverviewChannels;
use App\Actions\Overview\ListThingsToActOn;
use App\Enums\ContentPlan\ItemStatus;
use App\Enums\Notification\Type;
use App\Enums\SocialAccount\Platform;
use App\Mail\DailyDigest;
use App\Models\ContentPlanItem;
use App\Models\Post;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Timezone;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * One approver's morning digest for one workspace. Sends nothing when nothing needs them, and at most once per
 * local day (`user_workspace.daily_digest_sent_on`).
 */
#[DeleteWhenMissingModels]
class SendDailyDigest implements ShouldQueue
{
    use Queueable;

    /** A channel with nothing coming is still listed while its last post went out this recently. */
    public const int SILENT_DAYS = 7;

    /** A Page is "running out" when its last coming post is at most this many days after today. */
    public const int RUNNING_OUT_DAYS = 3;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public User $user, public Workspace $workspace) {}

    public function handle(): void
    {
        if (! $this->user->wantsEmailFor(Type::DailyDigest)) {
            return;
        }

        $this->workspace->loadMissing('account.subscriptions');

        // a lapsed account's links only lead to the plan page
        if (! $this->workspace->account?->hasAppAccess()) {
            return;
        }

        if (! $this->stillApproves()) {
            return;
        }

        $mailable = $this->digest();

        if ($mailable === null) {
            return;
        }

        // the mailable is queued, so this only covers queueing it: a failed queue push rolls the claim back and the job
        // retries; a failed delivery is retried by the mail job itself (DailyDigest::$tries)
        DB::transaction(function () use ($mailable): void {
            if (! $this->claimToday()) {
                return;
            }

            Mail::to($this->user)->send($mailable);
        });
    }

    private function stillApproves(): bool
    {
        if (! $this->user->belongsToWorkspace($this->workspace)) {
            return false;
        }

        return ListPendingApprovals::isReviewer($this->workspace, $this->user);
    }

    /**
     * Marks today as sent for this user and workspace; false when another run already did.
     */
    private function claimToday(): bool
    {
        $today = CarbonImmutable::now($this->timezone())->toDateString();

        return $this->user->workspaces()
            ->newPivotStatementForId($this->workspace->id)
            ->where(fn ($query) => $query->whereNull('daily_digest_sent_on')->orWhere('daily_digest_sent_on', '<', $today))
            ->update(['daily_digest_sent_on' => $today]) === 1;
    }

    private function digest(): ?DailyDigest
    {
        $rows = collect(ListThingsToActOn::execute($this->workspace, $this->user))->keyBy('kind');
        $channels = collect(BuildOverviewChannels::execute($this->workspace, $this->user));
        $today = $this->today($channels);
        $runningOut = $this->runningOut($channels);

        if ($rows->isEmpty() && $today === [] && $runningOut === []) {
            return null;
        }

        return new DailyDigest(
            workspace: $this->workspace,
            recipient: $this->user,
            approvals: transform($rows->get('approvals'), fn (array $row): array => ['count' => $row['count']]),
            disconnected: transform($rows->get('disconnected'), fn (array $row): array => [
                'count' => $row['count'],
                'names' => $channels->where('connected', false)->pluck('name')->values()->all(),
                'canAct' => $row['can_act'],
            ]),
            failedCount: data_get($rows->get('failed'), 'count', 0),
            missingImagesCount: data_get($rows->get('missing_images'), 'count', 0),
            today: $today,
            runningOut: $runningOut,
        );
    }

    /**
     * What still goes out today in the recipient's zone, per connected channel in the sidebar order: scheduled posts,
     * and the older content plan posts that have no post of their own.
     *
     * @param  Collection<int, array<string, mixed>>  $channels
     * @return list<array{platform: Platform, name: string, times: list<CarbonImmutable>}>
     */
    private function today(Collection $channels): array
    {
        $connected = $channels->where('connected', true);
        $now = CarbonImmutable::now();
        $until = CarbonImmutable::now($this->timezone())->endOfDay()->utc();

        $posts = Post::query()
            ->whereIn('social_account_id', $connected->pluck('id'))
            ->scheduled()
            ->whereBetween('scheduled_at', [$now, $until])
            ->get(['social_account_id', 'scheduled_at'])
            ->toBase()
            ->map(fn (Post $post): array => ['channel' => $post->social_account_id, 'at' => $post->scheduled_at]);

        $planned = ContentPlanItem::query()
            ->join('content_plans', 'content_plans.id', '=', 'content_plan_items.content_plan_id')
            ->join('brand_profiles', 'brand_profiles.id', '=', 'content_plans.brand_profile_id')
            ->whereIn('brand_profiles.social_account_id', $connected->pluck('id'))
            ->where('content_plan_items.status', ItemStatus::Scheduled)
            ->whereNull('content_plan_items.post_id')
            ->whereBetween('content_plan_items.publish_at', [$now, $until])
            ->get(['brand_profiles.social_account_id', 'content_plan_items.publish_at'])
            ->toBase()
            ->map(fn (ContentPlanItem $item): array => ['channel' => $item->getAttribute('social_account_id'), 'at' => $item->publish_at]);

        $going = $posts->concat($planned)->sortBy('at')->groupBy('channel');

        return $connected
            ->filter(fn (array $channel): bool => $going->has($channel['id']))
            ->map(fn (array $channel): array => [
                'platform' => Platform::from($channel['platform']),
                'name' => $channel['name'],
                'times' => $going->get($channel['id'])
                    ->map(fn (array $coming): CarbonImmutable => CarbonImmutable::instance($coming['at']))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }

    /**
     * Channels whose schedule ends soon, and those that just ran empty (no date). A channel silent for longer is not
     * listed: it would be listed every morning.
     *
     * @param  Collection<int, array<string, mixed>>  $channels
     * @return list<array{platform: Platform, name: string, date: string|null}>
     */
    private function runningOut(Collection $channels): array
    {
        $last = CarbonImmutable::now($this->timezone())->addDays(self::RUNNING_OUT_DAYS)->toDateString();
        $recentlyActive = Post::query()
            ->whereIn('social_account_id', $channels->pluck('id'))
            ->wentOut()
            ->where('published_at', '>=', CarbonImmutable::now()->subDays(self::SILENT_DAYS))
            ->pluck('social_account_id')
            ->flip();

        return $channels
            ->filter(function (array $channel) use ($last, $recentlyActive): bool {
                if (blank($channel['scheduled_until'])) {
                    return $recentlyActive->has($channel['id']);
                }

                return $channel['scheduled_until'] <= $last;
            })
            ->map(fn (array $channel): array => [
                'platform' => Platform::from($channel['platform']),
                'name' => $channel['name'],
                'date' => $channel['scheduled_until'],
            ])
            ->values()
            ->all();
    }

    private function timezone(): string
    {
        return Timezone::normalize($this->user->timezone);
    }
}
