<?php

declare(strict_types=1);

namespace App\Actions\Idea\Approval;

use App\Enums\User\Locale;
use App\Models\IdeaStage;
use App\Models\Workspace;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Finds the board's "In Progress" and "Done" columns: by their default name in any
 * language first, then by position (second column / last column).
 */
class ResolveIdeaWorkflowStages
{
    /**
     * @return array{in_progress: ?string, done: ?string}
     */
    public static function execute(Workspace $workspace): array
    {
        /** @var Collection<int, IdeaStage> $stages */
        $stages = $workspace->ideaStages()->orderBy('position')->get(['id', 'name', 'position']);

        return [
            'in_progress' => self::byName($stages, 'in_progress')?->id ?? $stages->get(1)?->id,
            'done' => self::byName($stages, 'done')?->id ?? $stages->last()?->id,
        ];
    }

    public static function doneStageId(Workspace $workspace): ?string
    {
        return self::execute($workspace)['done'];
    }

    /**
     * @param  Collection<int, IdeaStage>  $stages
     */
    private static function byName(Collection $stages, string $key): ?IdeaStage
    {
        $names = collect(Locale::cases())
            ->map(fn (Locale $locale): string => self::normalize(__("create.ideas.default_stages.{$key}", [], $locale->value)))
            ->push(self::normalize(Str::headline($key)))
            ->unique();

        return $stages->first(fn (IdeaStage $stage): bool => $names->contains(self::normalize($stage->name)));
    }

    private static function normalize(string $name): string
    {
        return Str::of($name)->lower()->squish()->toString();
    }
}
