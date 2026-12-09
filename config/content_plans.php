<?php

declare(strict_types=1);

return [
    /*
    | Dry run ("chạy thử"): emails of the content plan module are written to the log instead of
    | being sent, and nothing is published to Facebook.
    */
    'dry_run' => (bool) env('CONTENT_PLAN_DRY_RUN', false),

    // How long the boss's approval link works, in days.
    'review_days' => (int) env('CONTENT_PLAN_REVIEW_DAYS', 14),
];
