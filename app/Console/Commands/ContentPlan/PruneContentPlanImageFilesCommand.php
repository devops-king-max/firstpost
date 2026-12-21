<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Models\ContentPlanImage;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Number;

#[Signature('content-plans:prune-image-files {--dry-run : List the files without deleting anything} {--older-than=60 : Only touch files last modified this many minutes ago or earlier}')]
#[Description('Delete design image files under medias/content-plans that no image row points at')]
class PruneContentPlanImageFilesCommand extends Command
{
    private const int CHUNK = 500;

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $cutoff = now()->subMinutes(max(0, (int) $this->option('older-than')))->getTimestamp();
        $directory = StoreContentPlanImages::DIRECTORY;
        $count = 0;
        $bytes = 0;

        foreach ($this->disks() as $diskName) {
            $disk = Storage::disk($diskName);

            foreach (array_chunk($disk->allFiles($directory), self::CHUNK) as $paths) {
                $paths = array_values(array_filter($paths, fn (string $path): bool => str_starts_with($path, "{$directory}/")));
                $referenced = ContentPlanImage::query()->where('disk', $diskName)->whereIn('path', $paths)->pluck('path')->all();

                foreach (array_diff($paths, $referenced) as $path) {
                    if ($disk->lastModified($path) > $cutoff) {
                        continue;
                    }

                    $size = $disk->size($path);
                    $this->line($dryRun ? "[dry run] {$diskName}:{$path}" : "{$diskName}:{$path}");

                    if (! $dryRun) {
                        $disk->delete($path);
                    }

                    $count++;
                    $bytes += $size;
                }
            }
        }

        $verb = $dryRun ? 'would be deleted' : 'deleted';
        $this->info("{$count} orphan file(s), ".Number::fileSize($bytes).", {$verb}.");

        return self::SUCCESS;
    }

    /**
     * The default disk plus any disk an image row names.
     *
     * @return array<int, string>
     */
    private function disks(): array
    {
        $named = ContentPlanImage::query()->distinct()->pluck('disk')->all();

        return array_values(array_unique([config('filesystems.default'), ...$named]));
    }
}
