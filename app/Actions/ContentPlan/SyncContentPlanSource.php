<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Actions\Idea\CreateIdea;
use App\Dto\ContentPlan\ParsedContentPlan;
use App\Dto\ContentPlan\PlannedPost;
use App\Enums\Idea\GenerationStatus;
use App\Events\ContentPlan\ContentPlanIdeaImported;
use App\Exceptions\ContentPlan\ContentPlanFetchException;
use App\Models\ContentPlanSource;
use App\Models\Idea;
use App\Support\ContentPlan\ContentPlanSheet;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Imports one content plan tab into the workspace's ideas: one idea per post
 * row, keyed by the row's ID, so a re-sync never duplicates. A row becomes a
 * new idea with generation pending; while it stays pending a re-sync refreshes
 * its publish time and brief, and its title only while nobody edited it. Once
 * generation or approval started, the idea is left alone.
 */
class SyncContentPlanSource
{
    private const int TIMEOUT_SECONDS = 30;

    private const int TITLE_MAX_LENGTH = 255;

    private const int ERROR_MAX_LENGTH = 1000;

    /**
     * @return array{created: int, updated: int, unchanged: int, locked: int, skipped: list<array{row_key: string, reason: string}>}
     */
    public static function execute(ContentPlanSource $source): array
    {
        try {
            $plan = self::read($source);
            $result = self::import($source, $plan);
        } catch (Throwable $exception) {
            $source->forceFill(['last_error' => Str::limit($exception->getMessage(), self::ERROR_MAX_LENGTH)])->save();

            throw $exception;
        }

        $source->forceFill(['last_synced_at' => now(), 'last_error' => null])->save();

        return $result;
    }

    /**
     * Fetches and parses the tab without writing anything.
     */
    public static function read(ContentPlanSource $source): ParsedContentPlan
    {
        return ContentPlanSheet::parse(
            self::fetch($source),
            $source->socialAccount->timezone,
            CarbonImmutable::now(),
            config('trypost.content_plan.import_statuses'),
        );
    }

    /**
     * The title an import writes for a brief, so a re-sync can tell whether a person changed it.
     *
     * @param  array<string, mixed>|null  $brief
     */
    public static function titleFor(?array $brief, string $rowKey): string
    {
        $hook = (string) data_get($brief, 'hook', '');

        if (filled($hook)) {
            return Str::limit($hook, self::TITLE_MAX_LENGTH - 3);
        }

        $angle = (string) data_get($brief, 'angle', '');

        if (filled($angle)) {
            return Str::limit($angle, self::TITLE_MAX_LENGTH - 3);
        }

        return $rowKey;
    }

    private static function fetch(ContentPlanSource $source): string
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)->get($source->csvUrl());
        } catch (ConnectionException $exception) {
            throw new ContentPlanFetchException("Could not reach Google Sheets: {$exception->getMessage()}", previous: $exception);
        }

        if ($response->failed()) {
            throw new ContentPlanFetchException("Google Sheets answered HTTP {$response->status()}; is the sheet shared with anyone who has the link?");
        }

        return $response->body();
    }

    /**
     * @return array{created: int, updated: int, unchanged: int, locked: int, skipped: list<array{row_key: string, reason: string}>}
     */
    private static function import(ContentPlanSource $source, ParsedContentPlan $plan): array
    {
        $counts = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'locked' => 0];

        $created = DB::transaction(function () use ($source, $plan, &$counts): array {
            $created = [];

            foreach ($plan->posts as $post) {
                $outcome = self::upsert($source, $post);
                $kind = data_get($outcome, 'outcome');
                $counts[$kind]++;

                if ($kind === 'created') {
                    $created[] = data_get($outcome, 'idea');
                }
            }

            return $created;
        });

        foreach ($created as $idea) {
            ContentPlanIdeaImported::dispatch($idea);
        }

        return [...$counts, 'skipped' => $plan->skipped];
    }

    /**
     * @return array{outcome: 'created'|'updated'|'unchanged'|'locked', idea: Idea}
     */
    private static function upsert(ContentPlanSource $source, PlannedPost $post): array
    {
        $idea = Idea::query()
            ->where('content_plan_source_id', $source->id)
            ->where('source_row_key', $post->rowKey)
            ->lockForUpdate()
            ->first();

        if ($idea === null) {
            return ['outcome' => 'created', 'idea' => self::create($source, $post)];
        }

        if (self::isLocked($idea)) {
            return ['outcome' => 'locked', 'idea' => $idea];
        }

        $title = $idea->title;

        if (! self::wasEditedByPerson($idea)) {
            $title = self::titleFor($post->brief, $post->rowKey);
        }

        if (! self::differs($idea, $post, $title)) {
            return ['outcome' => 'unchanged', 'idea' => $idea];
        }

        $idea->update([
            'title' => $title,
            'planned_publish_at' => $post->publishAt,
            'source_brief' => $post->brief,
        ]);

        return ['outcome' => 'updated', 'idea' => $idea];
    }

    /**
     * Compared by hand rather than with isDirty(): MySQL reorders JSON object keys,
     * so the stored brief must be compared without regard to key order (==).
     */
    private static function differs(Idea $idea, PlannedPost $post, ?string $title): bool
    {
        if ($idea->title !== $title) {
            return true;
        }

        if ($idea->planned_publish_at === null || ! $idea->planned_publish_at->equalTo($post->publishAt)) {
            return true;
        }

        return $idea->source_brief != $post->brief;
    }

    private static function create(ContentPlanSource $source, PlannedPost $post): Idea
    {
        $workspace = $source->workspace;
        $stageId = $workspace->ideaStages()->value('id');

        return $workspace->ideas()->create([
            'user_id' => $workspace->user_id,
            'idea_stage_id' => $stageId,
            'title' => self::titleFor($post->brief, $post->rowKey),
            'body' => null,
            'media' => [],
            'position' => CreateIdea::nextPosition($workspace, $stageId),
            'content_plan_source_id' => $source->id,
            'source_row_key' => $post->rowKey,
            'planned_publish_at' => $post->publishAt,
            'source_brief' => $post->brief,
            'generation_status' => GenerationStatus::Pending,
        ]);
    }

    /**
     * Generation or approval has started: the idea is no longer the import's to change.
     */
    private static function isLocked(Idea $idea): bool
    {
        if ($idea->generation_status !== GenerationStatus::Pending) {
            return true;
        }

        return filled($idea->approval_status);
    }

    /**
     * A person wrote a body, or the title is no longer the one the import wrote from the stored brief.
     */
    private static function wasEditedByPerson(Idea $idea): bool
    {
        if (filled($idea->body)) {
            return true;
        }

        return $idea->title !== self::titleFor($idea->source_brief, (string) $idea->source_row_key);
    }
}
