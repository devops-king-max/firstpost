<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Enums\ContentPlan\ItemStatus;
use App\Exceptions\ContentPlan\PagePublishException;
use App\Mail\ContentPlanPublishFailed;
use App\Models\ContentPlanItem;
use App\Support\ContentPlan\PlanMail;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * One try at publishing a scheduled post. A try that fails is repeated after a wait, up to MAX_ATTEMPTS tries in all;
 * after the last one (or at once when trying again cannot help) the post becomes "Lỗi đăng" and the person who
 * scheduled it gets an email. On success the post's link is filled in.
 */
class PublishContentPlanItem
{
    public const int MAX_ATTEMPTS = 3;

    /** Minutes to wait after the 1st and the 2nd failed try. */
    public const array BACKOFF_MINUTES = [5, 15];

    /** A try that has not finished after this long is taken as dead and may be started again. */
    public const int STUCK_MINUTES = 15;

    /**
     * Posts without a real post of their own (scheduled before the plan used the normal publisher) that are due and not being tried now: scheduled, their time has come and no wait is left.
     * Marks each as being tried, so two runs never publish the same post.
     *
     * @return list<string> the ids claimed
     */
    public static function claimDue(): array
    {
        $claimed = [];

        ContentPlanItem::query()
            ->where('status', ItemStatus::Scheduled)
            ->whereNull('post_id')
            ->where('publish_at', '<=', now())
            ->where(fn ($query) => $query->whereNull('next_attempt_at')->orWhere('next_attempt_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('publishing_at')->orWhere('publishing_at', '<', now()->subMinutes(self::STUCK_MINUTES)))
            ->orderBy('publish_at')
            ->pluck('id')
            ->each(function (string $id) use (&$claimed): void {
                $taken = ContentPlanItem::query()
                    ->whereKey($id)
                    ->where('status', ItemStatus::Scheduled)
                    ->where(fn ($query) => $query->whereNull('publishing_at')->orWhere('publishing_at', '<', now()->subMinutes(self::STUCK_MINUTES)))
                    ->update(['publishing_at' => now()]);

                if ($taken === 1) {
                    $claimed[] = $id;
                }
            });

        return $claimed;
    }

    public static function execute(ContentPlanItem $item): void
    {
        $item->refresh()->loadMissing('plan.brand.socialAccount', 'plan.brand.workspace.owner', 'scheduler');

        // taken out of the schedule, or already published, since it was claimed
        if ($item->status !== ItemStatus::Scheduled) {
            $item->update(['publishing_at' => null]);

            return;
        }

        try {
            $result = config('content_plans.dry_run') ? self::dryRun($item) : PublishToFacebookPage::execute($item);
        } catch (PagePublishException $exception) {
            self::failed($item, $exception->getMessage(), $exception->retryable);

            return;
        } catch (Throwable $exception) {
            report($exception);
            self::failed($item, __('content_plans.publish.error_unknown', ['message' => $exception->getMessage()]), true);

            return;
        }

        $item->update([
            'status' => ItemStatus::Published,
            'post_url' => $result['url'],
            'published_at' => now(),
            'publishing_at' => null,
            'next_attempt_at' => null,
            'publish_error' => null,
            'publish_attempts' => $item->publish_attempts + 1,
        ]);
    }

    /**
     * Dry run: nothing goes to Facebook; the post is marked published with a link that says so.
     *
     * @return array{id: string, url: string}
     */
    private static function dryRun(ContentPlanItem $item): array
    {
        Log::info('Content plan dry run: would publish to Facebook', [
            'item' => $item->code,
            'message' => PublishToFacebookPage::message($item),
            'images' => $item->images()->pluck('path')->all(),
        ]);

        return ['id' => "dry-run-{$item->id}", 'url' => 'https://www.facebook.com/dry-run-'.$item->id];
    }

    private static function failed(ContentPlanItem $item, string $message, bool $retryable): void
    {
        $attempts = $item->publish_attempts + 1;

        if ($retryable && $attempts < self::MAX_ATTEMPTS) {
            $item->update([
                'publish_attempts' => $attempts,
                'publish_error' => $message,
                'next_attempt_at' => now()->addMinutes(self::BACKOFF_MINUTES[$attempts - 1] ?? 15),
                'publishing_at' => null,
            ]);

            return;
        }

        $item->update([
            'status' => ItemStatus::Failed,
            'publish_attempts' => $attempts,
            'publish_error' => $message,
            'next_attempt_at' => null,
            'publishing_at' => null,
        ]);

        $recipient = $item->scheduler ?? $item->plan->brand->workspace?->owner;

        if ($recipient !== null) {
            PlanMail::send($recipient->email, new ContentPlanPublishFailed($item->id), $recipient->preferredLocale());
        }
    }
}
