<?php

declare(strict_types=1);

namespace App\Services\ContentPlan;

use App\Dto\ContentPlan\GeneratedImage;
use App\Exceptions\ContentPlan\ContentPlanImageException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

/**
 * Draws a content plan image with a Cloudflare Workers AI text-to-image model (FLUX.1 schnell by default):
 * https://developers.cloudflare.com/workers-ai/models/flux-1-schnell/
 *
 * The model takes only a prompt and a number of steps (no size or aspect), so the landscape intent lives in
 * the prompt. It answers `{"result": {"image": "<base64 JPEG>"}, "success": true}`.
 */
class CloudflareImageGenerator
{
    /** The model's documented prompt limit. */
    private const int MAX_PROMPT_LENGTH = 2048;

    private const int MAX_STEPS = 8;

    private const int TIMEOUT_SECONDS = 120;

    public function generate(string $prompt): GeneratedImage
    {
        $model = (string) config('trypost.content_plan.cloudflare.image_model');

        try {
            $response = Http::withToken((string) config('trypost.content_plan.cloudflare.token'))
                ->acceptJson()
                ->asJson()
                ->timeout(self::TIMEOUT_SECONDS)
                ->post($this->endpoint($model), [
                    'prompt' => Str::limit(Str::trim($prompt), self::MAX_PROMPT_LENGTH, ''),
                    'steps' => $this->steps(),
                ]);
        } catch (ConnectionException $exception) {
            throw new ContentPlanImageException("Cloudflare Workers AI could not be reached: {$exception->getMessage()}", previous: $exception);
        }

        if ($response->failed() || $response->json('success') !== true) {
            throw new ContentPlanImageException("Cloudflare Workers AI refused the image ({$response->status()}): {$this->errors($response->json('errors'))}");
        }

        $content = base64_decode((string) $response->json('result.image'), true);

        // A strict decode answers false (not an empty string) for data that is not base64.
        if ($content === false || blank($content)) {
            throw new ContentPlanImageException('Cloudflare Workers AI answered without a readable image.');
        }

        return new GeneratedImage($content, 'image/jpeg');
    }

    private function endpoint(string $model): string
    {
        $api = config('trypost.content_plan.cloudflare.api');
        $account = config('trypost.content_plan.cloudflare.account_id');

        return "{$api}/client/v4/accounts/{$account}/ai/run/{$model}";
    }

    private function steps(): int
    {
        return (int) Number::clamp((int) config('trypost.content_plan.cloudflare.image_steps'), 1, self::MAX_STEPS);
    }

    private function errorCode(mixed $error): string
    {
        return (string) data_get($error, 'code', '');
    }

    /**
     * The `errors` of a Cloudflare API answer, as one line ("7003: No route for that URI").
     */
    private function errors(mixed $errors): string
    {
        if (! is_array($errors) || blank($errors)) {
            return 'no error detail';
        }

        return collect($errors)
            ->map(fn (mixed $error): string => Str::trim("{$this->errorCode($error)}: ".data_get($error, 'message', ''), ': '))
            ->filter()
            ->implode('; ');
    }
}
