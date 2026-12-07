<?php

declare(strict_types=1);

namespace App\Jobs\ContentPlan;

use App\Actions\ContentPlan\GenerateContentPlanIdea as GenerateIdea;
use App\Models\Idea;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Throwable;

/**
 * Writes and draws one content plan idea. A failed attempt is retried with a growing
 * wait; after the last one the idea is marked failed and nobody is emailed.
 */
#[DeleteWhenMissingModels]
class GenerateContentPlanIdea implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [60, 300];

    public int $timeout = 600;

    public int $uniqueFor = 900;

    public function __construct(
        public Idea $idea,
        public ?string $feedback = null,
    ) {}

    public function uniqueId(): string
    {
        return $this->idea->id;
    }

    public function handle(): void
    {
        GenerateIdea::execute($this->idea, $this->feedback);
    }

    public function failed(?Throwable $exception): void
    {
        GenerateIdea::fail($this->idea, (string) $exception?->getMessage());
    }
}
