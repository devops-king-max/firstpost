<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\QueueContentPlanGeneration;
use App\Actions\ContentPlan\SyncContentPlanSource;
use App\Enums\Idea\GenerationStatus;
use App\Models\ContentPlanSource;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class SyncContentPlansCommand extends Command
{
    private const int PREVIEW_ROWS = 3;

    protected $signature = 'content-plan:sync
        {--source= : ID of one content plan to sync}
        {--dry-run : Read and parse the sheets without writing anything}';

    protected $description = 'Import every registered content plan sheet into ideas';

    public function handle(): int
    {
        $sources = ContentPlanSource::query()
            ->with(['socialAccount', 'workspace'])
            ->when(filled($this->option('source')), fn (Builder $query) => $query->whereKey((string) $this->option('source')))
            ->orderBy('created_at')
            ->get();

        if (filled($this->option('source')) && $sources->isEmpty()) {
            $this->error('Content plan not found.');

            return self::FAILURE;
        }

        $failed = 0;

        foreach ($sources as $source) {
            try {
                $this->sync($source);
            } catch (Throwable $exception) {
                $failed++;
                $this->error("{$source->name}: {$exception->getMessage()}");
            }
        }

        if ($failed > 0) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function sync(ContentPlanSource $source): void
    {
        if ($this->option('dry-run')) {
            $this->preview($source);

            return;
        }

        $result = SyncContentPlanSource::execute($source);
        $skipped = count($result['skipped']);
        // Picks up ideas whose generation never ran (a lost job, a worker that was down).
        QueueContentPlanGeneration::execute([GenerationStatus::Pending], $source->id);

        $this->info("{$source->name}: {$result['created']} created, {$result['updated']} updated, {$result['unchanged']} unchanged, {$result['locked']} left alone, {$skipped} skipped.");
        $this->reportSkipped($result['skipped']);
    }

    private function preview(ContentPlanSource $source): void
    {
        $plan = SyncContentPlanSource::read($source);
        $count = count($plan->posts);
        $skipped = count($plan->skipped);

        $this->info("{$source->name} (dry run): {$count} to import, {$skipped} skipped.");

        foreach (array_slice($plan->posts, 0, self::PREVIEW_ROWS) as $post) {
            $local = $post->publishAt->setTimezone($source->socialAccount->timezone);
            $this->line("  {$post->rowKey}: {$post->publishAt->toIso8601String()} UTC ({$local->toDateTimeString()} {$local->tzName})");
        }

        $this->reportSkipped($plan->skipped);
    }

    /**
     * @param  list<array{row_key: string, reason: string}>  $skipped
     */
    private function reportSkipped(array $skipped): void
    {
        foreach ($skipped as $row) {
            $this->line("  skipped {$row['row_key']}: {$row['reason']}");
        }
    }
}
