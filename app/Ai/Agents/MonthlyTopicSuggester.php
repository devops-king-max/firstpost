<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Proposes the content topics a brand could cover in one month, so the planner can pick a few
 * before the month's table is built.
 */
#[MaxTokens(4000)]
class MonthlyTopicSuggester implements Agent
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context  the variables of the prompts.content_plan.topics view
     */
    public function __construct(public array $context) {}

    public function instructions(): string
    {
        return view('prompts.content_plan.topics', $this->context)->render();
    }
}
