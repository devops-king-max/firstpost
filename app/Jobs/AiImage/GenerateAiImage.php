<?php

declare(strict_types=1);

namespace App\Jobs\AiImage;

use App\Actions\AiImage\DrawAiImage;
use App\Enums\AiImage\Status;
use App\Models\AiImage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Throwable;

/**
 * Draws one image on its own queue, so a slow AI never holds up publishing.
 */
#[DeleteWhenMissingModels]
class GenerateAiImage implements ShouldQueue
{
    use Queueable;

    public const string QUEUE = 'ai-images';

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [15, 45];

    public int $timeout = 240;

    public function __construct(public AiImage $image)
    {
        $this->onQueue(self::QUEUE);
        $this->afterCommit();
    }

    public function handle(DrawAiImage $draw): void
    {
        $draw->execute($this->image);
    }

    public function failed(?Throwable $exception): void
    {
        AiImage::query()
            ->whereKey($this->image->id)
            ->where('status', Status::Generating)
            ->update(['status' => Status::Failed]);
    }
}
