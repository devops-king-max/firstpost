<?php

declare(strict_types=1);

namespace App\Events\ContentPlan;

use App\Models\Idea;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A content plan row became a new idea (generation_status pending), after the
 * import committed. The caption and image generation listens here.
 */
class ContentPlanIdeaImported
{
    use Dispatchable, SerializesModels;

    public function __construct(public Idea $idea) {}
}
