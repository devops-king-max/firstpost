<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Actions\Idea\Approval\RequestIdeaApproval;
use App\Actions\Media\SyncOwnedMedia;
use App\Ai\Agents\ContentPlanCaptionWriter;
use App\Ai\Agents\ContentPlanImageSceneWriter;
use App\Dto\ContentPlan\GeneratedImage;
use App\Enums\Idea\GenerationStatus;
use App\Enums\Notification\Type;
use App\Enums\User\Locale;
use App\Jobs\SendNotification;
use App\Mail\ContentPlanIdeaReady;
use App\Models\ContentPlanSource;
use App\Models\Idea;
use App\Models\Media;
use App\Models\User;
use App\Services\ContentPlan\CloudflareImageGenerator;
use App\Services\ContentPlan\ImageTextOverlay;
use App\Support\Media\MediaCopyBatch;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Ai\Image;
use RuntimeException;
use Throwable;

/**
 * Writes the caption and draws the image of an idea imported from a content plan, then
 * puts it in the approver's inbox for the plan's Facebook channel and emails the approver.
 * A rejection with feedback runs it again with that feedback.
 */
class GenerateContentPlanIdea
{
    /**
     * Brief key => the label the caption prompt shows it under. The image text is the image's, not the caption's.
     */
    private const array CAPTION_BRIEF = [
        'pillar' => 'Content pillar',
        'angle' => 'Angle',
        'hook' => 'Hook',
        'caption_points' => 'Key points of the caption',
        'cta' => 'Call to action',
        'why_now' => 'Why it is posted now',
        'notes' => 'Notes and constraints',
    ];

    /**
     * Brief key => label for the image scene. The caption's call to action says nothing about the picture,
     * and the image text is set on top of it in code.
     */
    private const array SCENE_BRIEF = [
        'pillar' => 'Content pillar',
        'angle' => 'Angle',
        'hook' => 'Hook',
        'caption_points' => 'Key points of the post',
        'why_now' => 'Why it is posted now',
        'notes' => 'Notes and constraints',
    ];

    /** The scene is one short paragraph; anything longer was not a scene. */
    private const int SCENE_MAX_CHARS = 1_000;

    private const int TIMEOUT_SECONDS = 180;

    public static function execute(Idea $idea, ?string $feedback = null): void
    {
        $source = $idea->contentPlanSource;

        if ($source === null) {
            throw new RuntimeException("Idea {$idea->id} was not imported from a content plan.");
        }

        $owner = $idea->user ?? $idea->workspace->owner;

        if ($owner === null) {
            throw new RuntimeException("Idea {$idea->id} has no owner to write it for.");
        }

        $idea->update(['generation_status' => GenerationStatus::Generating, 'generation_error' => null]);

        $previousCaption = filled($feedback) ? $idea->body : null;
        $caption = self::caption($idea, $source, $owner, $previousCaption, $feedback);
        $media = self::image($idea, $source, $feedback);

        MediaCopyBatch::run(function (MediaCopyBatch $batch) use ($idea, $media): void {
            SyncOwnedMedia::execute($idea, [['id' => $media->id]], $batch, errorKey: 'media_ids');
        });

        $idea->update([
            'body' => $caption,
            'generation_status' => GenerationStatus::Generated,
        ]);

        self::requestApproval($idea->refresh(), $source, $owner);
    }

    /**
     * Marks the idea failed after its last attempt; no approval and no email.
     */
    public static function fail(Idea $idea, string $error): void
    {
        $message = Str::limit($error, 1000);

        $idea->update(['generation_status' => GenerationStatus::Failed, 'generation_error' => $message]);
        $idea->contentPlanSource?->update(['last_error' => "{$idea->source_row_key}: {$message}"]);

        Log::warning('Content plan idea generation failed.', ['idea_id' => $idea->id, 'error' => $message]);
    }

    private static function caption(Idea $idea, ContentPlanSource $source, User $owner, ?string $previousCaption, ?string $feedback): string
    {
        $account = $source->socialAccount;

        $response = (new ContentPlanCaptionWriter(
            self::captionBrief($idea),
            (string) $account->accountDisplayName(),
            $owner->locale ?? Locale::DEFAULT,
            $account->maxContentLength(),
            $idea->workspace->writing_guide,
            $previousCaption,
            $feedback,
        ))->prompt(
            'Write the caption for this post.',
            provider: (string) config('ai.content_plan_provider'),
            model: transform(config('ai.content_plan_model'), fn (string $model): string => $model),
            timeout: self::TIMEOUT_SECONDS,
        );

        $caption = Str::trim((string) $response);

        if (blank($caption)) {
            throw new RuntimeException('The AI returned an empty caption.');
        }

        return Str::limit($caption, $account->maxContentLength() - 3);
    }

    /**
     * @return array<string, string>
     */
    private static function captionBrief(Idea $idea): array
    {
        return self::brief($idea, self::CAPTION_BRIEF);
    }

    /**
     * @param  array<string, string>  $labels
     * @return array<string, string>
     */
    private static function brief(Idea $idea, array $labels): array
    {
        return collect($labels)
            ->mapWithKeys(fn (string $label, string $key): array => [$label => (string) data_get($idea->source_brief, $key, '')])
            ->all();
    }

    /**
     * Draws the image and keeps it in the workspace library, from where it is copied into the idea.
     */
    private static function image(Idea $idea, ContentPlanSource $source, ?string $feedback): Media
    {
        // The model only draws the scene: image models garble Vietnamese text, so the row's
        // headline ("Gợi ý chữ trên ảnh") is set on top of it in code.
        $prompt = view('prompts.content_plan.image', [
            'scene' => self::scene($idea, $source, $feedback),
            'hook' => (string) data_get($idea->source_brief, 'hook', $idea->title),
            'angle' => (string) data_get($idea->source_brief, 'angle', ''),
            'pillar' => (string) data_get($idea->source_brief, 'pillar', ''),
            'feedback' => $feedback,
        ])->render();

        $image = app(ImageTextOverlay::class)->apply(self::draw($prompt), (string) data_get($idea->source_brief, 'image_text', ''));
        $temporary = tempnam(sys_get_temp_dir(), 'content_plan_');

        try {
            File::put($temporary, $image->content);

            return $idea->workspace->addMediaFromPath(
                $temporary,
                "{$idea->source_row_key}.{$image->extension()}",
                Media::COLLECTION_UPLOADS,
                [],
                null,
                $image->mime,
            );
        } finally {
            File::delete($temporary);
        }
    }

    /**
     * Asks the content plan's text model for a concrete English scene of the post. Without one (an error,
     * an empty answer) the image falls back to the template prompt, so the post still gets a picture.
     */
    private static function scene(Idea $idea, ContentPlanSource $source, ?string $feedback): ?string
    {
        try {
            $response = (new ContentPlanImageSceneWriter(
                $source->name,
                $source->brand_context,
                self::brief($idea, self::SCENE_BRIEF),
                $feedback,
            ))->prompt(
                'Describe the scene of this post\'s image.',
                provider: (string) config('ai.content_plan_provider'),
                model: transform(config('ai.content_plan_model'), fn (string $model): string => $model),
                timeout: self::TIMEOUT_SECONDS,
            );
        } catch (Throwable $exception) {
            Log::warning('Content plan image scene failed; drawing from the template prompt.', ['idea_id' => $idea->id, 'error' => Str::limit($exception->getMessage(), 500)]);

            return null;
        }

        $scene = Str::of((string) $response)->squish()->trim('"\' ')->toString();

        if (blank($scene)) {
            Log::warning('Content plan image scene was empty; drawing from the template prompt.', ['idea_id' => $idea->id]);

            return null;
        }

        return Str::limit($scene, self::SCENE_MAX_CHARS, '');
    }

    /**
     * Draws the image with the provider the install picked (`trypost.content_plan.image_provider`).
     */
    private static function draw(string $prompt): GeneratedImage
    {
        return match (config('trypost.content_plan.image_provider')) {
            'cloudflare' => app(CloudflareImageGenerator::class)->generate($prompt),
            'gemini' => self::drawWithGemini($prompt),
        };
    }

    private static function drawWithGemini(string $prompt): GeneratedImage
    {
        $image = Image::of($prompt)
            ->landscape()
            ->timeout(self::TIMEOUT_SECONDS)
            ->generate('gemini')
            ->firstImage();

        return new GeneratedImage($image->content(), $image->mime());
    }

    /**
     * Puts the idea in the approver's inbox for the plan's channel and emails each approver but the requester.
     * A workspace that cannot take the request (no approver, a channel without posting times) keeps the
     * generated idea and the reason, so a person can send it on.
     */
    private static function requestApproval(Idea $idea, ContentPlanSource $source, User $owner): void
    {
        try {
            RequestIdeaApproval::execute($idea, $owner, [$source->social_account_id]);
        } catch (ValidationException $exception) {
            $idea->update(['generation_error' => collect($exception->errors())->flatten()->join(' ')]);

            return;
        }

        foreach (self::approvers($idea, $owner) as $approver) {
            SendNotification::dispatch($approver, Type::Collaboration, new ContentPlanIdeaReady($idea->id, $owner, $approver));
        }
    }

    /**
     * The members the inbox treats as approvers, but never the person who asked.
     *
     * @return list<User>
     */
    private static function approvers(Idea $idea, User $requester): array
    {
        $workspace = $idea->workspace;

        return $workspace->members()
            ->get()
            ->push($workspace->owner)
            ->filter(fn (?User $user): bool => $workspace->isApprover($user) && $user->id !== $requester->id)
            ->unique('id')
            ->values()
            ->all();
    }
}
