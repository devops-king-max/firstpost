<?php

declare(strict_types=1);

namespace App\Dto\ContentPlan;

/**
 * What a content plan sheet holds: the rows to import and the post rows left out, with why.
 */
class ParsedContentPlan
{
    /**
     * @param  list<PlannedPost>  $posts
     * @param  list<array{row_key: string, reason: string}>  $skipped
     */
    public function __construct(
        public readonly array $posts,
        public readonly array $skipped,
    ) {}
}
