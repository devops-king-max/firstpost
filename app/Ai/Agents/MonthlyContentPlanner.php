<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\MaxTokens;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

/**
 * Plans a brand's Facebook posts for one month: one idea per publishing slot, grouped by week,
 * returned as JSON so it can fill the content plan table.
 */
#[MaxTokens(16000)]
class MonthlyContentPlanner implements Agent
{
    use Promptable;

    /**
     * @param  array<string, mixed>  $context  the variables of the prompts.content_plan.monthly view
     */
    public function __construct(public array $context) {}

    public function instructions(): string
    {
        return view('prompts.content_plan.monthly', $this->context)->render();
    }
}
