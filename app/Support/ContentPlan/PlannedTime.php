<?php

declare(strict_types=1);

namespace App\Support\ContentPlan;

use Carbon\CarbonInterface;

/**
 * Whether a content plan idea's planned publish time can still be kept when it is approved:
 * it must lie a few minutes ahead, so the post is never published the moment it is approved.
 */
class PlannedTime
{
    public const int MIN_LEAD_MINUTES = 5;

    public static function isSchedulable(?CarbonInterface $plannedAt): bool
    {
        if ($plannedAt === null) {
            return false;
        }

        return $plannedAt->greaterThanOrEqualTo(now()->addMinutes(self::MIN_LEAD_MINUTES));
    }
}
