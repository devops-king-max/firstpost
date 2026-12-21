<?php

declare(strict_types=1);

namespace App\Enums\ContentPlan;

use Illuminate\Support\Str;

/**
 * Where one post of a monthly content plan stands, from the AI draft to the published post.
 */
enum ItemStatus: string
{
    case AiDraft = 'ai_draft';
    case Planned = 'planned';
    case PendingReview = 'pending_review';
    case NeedsChanges = 'needs_changes';
    case Approved = 'approved';
    case Written = 'written';
    case HasMedia = 'has_media';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Failed = 'failed';

    public function label(): string
    {
        return __("content_plans.status.{$this->value}");
    }

    /**
     * Approved, or further along the way to being published.
     */
    /**
     * Whether someone filling the table may move a post from this status to the other. "Waiting", "approved"
     * and "needs changes" come only from the boss review, so they cannot be picked by hand, and a post the boss
     * has not approved cannot be moved past approval.
     */
    public function canBeSetByHand(self $to): bool
    {
        if ($to === $this) {
            return true;
        }

        if (in_array($to, [self::PendingReview, self::Approved, self::NeedsChanges], true)) {
            return false;
        }

        // these follow the real post: scheduling goes through the schedule action, the rest comes from the publisher
        if (in_array($to, [self::Scheduled, self::Published, self::Failed], true)) {
            return false;
        }

        return $this->isApproved() || ! $to->isApproved();
    }

    public function isApproved(): bool
    {
        return in_array($this, [self::Approved, self::Written, self::HasMedia, self::Scheduled, self::Published, self::Failed], true);
    }

    /**
     * The status a sheet cell names ("Kế hoạch", "Đã duyệt"…), in any letter case; unknown text is Planned.
     */
    public static function fromSheet(string $text): self
    {
        $wanted = Str::of($text)->squish()->lower()->toString();

        foreach (self::cases() as $case) {
            if (Str::lower((string) __("content_plans.status.{$case->value}", [], 'vi')) === $wanted) {
                return $case;
            }
        }

        return self::Planned;
    }
}
