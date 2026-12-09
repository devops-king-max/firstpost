<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Caption;

use App\Models\ContentPlanCaption;
use App\Models\ContentPlanItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Makes a caption the post's current one and keeps it as a new version; an approved post moves on (see ContentPlanItem::syncProgress).
 */
class SaveContentPlanCaption
{
    public static function execute(
        ContentPlanItem $item,
        string $caption,
        ?string $hashtags,
        string $source,
        ?User $user = null,
        ?string $guidance = null,
    ): ContentPlanCaption {
        $caption = trim(str_replace("\r\n", "\n", $caption));
        $hashtags = self::hashtags((string) $hashtags);

        return DB::transaction(function () use ($item, $caption, $hashtags, $source, $user, $guidance): ContentPlanCaption {
            ContentPlanItem::query()->whereKey($item->id)->lockForUpdate()->first();
            $version = (int) $item->captions()->reorder()->max('version') + 1;

            $saved = $item->captions()->create([
                'version' => $version,
                'caption' => $caption,
                'hashtags' => $hashtags,
                'source' => $source,
                'guidance' => $guidance,
                'created_by' => $user?->id,
            ]);

            self::apply($item, $saved);

            return $saved;
        });
    }

    /**
     * Uses a saved version as the post's caption again.
     */
    public static function apply(ContentPlanItem $item, ContentPlanCaption $caption): void
    {
        $item->update(['caption' => $caption->caption, 'hashtags' => $caption->hashtags]);
        $item->syncProgress();
    }

    /**
     * "#a, b  #a #C" → "#a #b #C": one space between tags, each with its #, without repeats.
     */
    public static function hashtags(string $text): ?string
    {
        $tags = collect(preg_split('/[\s,;]+/u', $text) ?: [])
            ->map(fn (string $tag): string => ltrim(trim($tag), '#'))
            ->filter()
            ->unique(fn (string $tag): string => Str::lower($tag))
            ->map(fn (string $tag): string => '#'.$tag);

        return $tags->isEmpty() ? null : $tags->implode(' ');
    }
}
