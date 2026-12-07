<?php

declare(strict_types=1);

namespace App\Dto\ContentPlan;

use Carbon\CarbonImmutable;

/**
 * One post row of a content plan sheet, its publish time resolved to UTC.
 */
class PlannedPost
{
    /**
     * @param  array{pillar: string, status: string, angle: string, hook: string, image_text: string, caption_points: string, cta: string, why_now: string, notes: string, post_link: string, publish_cell: string}  $brief
     */
    public function __construct(
        public readonly string $rowKey,
        public readonly CarbonImmutable $publishAt,
        public readonly array $brief,
    ) {}
}
