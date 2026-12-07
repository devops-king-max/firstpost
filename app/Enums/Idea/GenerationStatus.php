<?php

declare(strict_types=1);

namespace App\Enums\Idea;

/**
 * Where an idea imported from a content plan stands in drafting its caption and
 * image. The import sets Pending on a new row; the generation step moves it on.
 */
enum GenerationStatus: string
{
    case Pending = 'pending';
    case Generating = 'generating';
    case Generated = 'generated';
    case Failed = 'failed';
}
