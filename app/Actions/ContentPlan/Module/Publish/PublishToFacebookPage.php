<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan\Module\Publish;

use App\Enums\SocialAccount\Platform;
use App\Enums\SocialAccount\Status;
use App\Exceptions\ContentPlan\PagePublishException;
use App\Models\ContentPlanImage;
use App\Models\ContentPlanItem;
use App\Models\SocialAccount;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Publishes one post of a content plan to the brand's Facebook Page with the Graph API: its caption and hashtags
 * with the design images (one image as a photo post, several as one post with every image attached).
 * Returns the id and the link of the post Facebook created.
 */
class PublishToFacebookPage
{
    /** Graph error codes where trying again cannot help: an invalid or expired token, a missing permission. */
    private const array FINAL_ERROR_CODES = [10, 190, 200, 283, 368];

    /**
     * @return array{id: string, url: string}
     */
    public static function execute(ContentPlanItem $item): array
    {
        $account = self::account($item);
        $images = $item->images()->get();

        if ($images->isEmpty()) {
            throw new PagePublishException(__('content_plans.publish.error_no_images'), retryable: false);
        }

        $page = (string) $account->platform_user_id;
        $token = (string) $account->access_token;
        $message = self::message($item);

        $id = $images->count() === 1
            ? self::singlePhoto($page, $token, $message, $images->first())
            : self::feedWithPhotos($page, $token, $message, $images->all());

        return ['id' => $id, 'url' => "https://www.facebook.com/{$id}"];
    }

    /**
     * The caption, then the hashtags on their own line unless the caption already holds them.
     */
    public static function message(ContentPlanItem $item): string
    {
        $caption = trim((string) $item->caption);
        $hashtags = trim((string) $item->hashtags);

        if ($hashtags === '' || str_contains($caption, $hashtags)) {
            return $caption;
        }

        return $caption."\n\n".$hashtags;
    }

    /**
     * The Page the post goes to, when it is connected; null with the reason in `$problem` when it is not.
     */
    public static function problem(ContentPlanItem $item): ?string
    {
        $account = $item->plan->brand->socialAccount;

        return match (true) {
            $account === null || $account->platform !== Platform::Facebook => __('content_plans.publish.error_no_page'),
            $account->status === Status::Disconnected => __('content_plans.publish.error_disconnected'),
            $account->status === Status::TokenExpired => __('content_plans.publish.error_token'),
            default => null,
        };
    }

    private static function account(ContentPlanItem $item): SocialAccount
    {
        $problem = self::problem($item);

        if ($problem !== null) {
            throw new PagePublishException($problem, retryable: false);
        }

        return $item->plan->brand->socialAccount;
    }

    private static function singlePhoto(string $page, string $token, string $message, ContentPlanImage $image): string
    {
        $data = self::post("{$page}/photos", ['url' => $image->url(), 'message' => $message, 'access_token' => $token])->json();

        return self::postId(data_get($data, 'post_id') ?? data_get($data, 'id'));
    }

    /**
     * Every image is uploaded unpublished, then one feed post attaches them in order.
     *
     * @param  list<ContentPlanImage>  $images
     */
    private static function feedWithPhotos(string $page, string $token, string $message, array $images): string
    {
        $payload = ['message' => $message, 'access_token' => $token];

        foreach ($images as $index => $image) {
            $photo = self::post("{$page}/photos", ['url' => $image->url(), 'published' => 'false', 'access_token' => $token])->json('id');

            if (! is_string($photo) || $photo === '') {
                throw new PagePublishException(__('content_plans.publish.error_upload', ['name' => $image->original_name]));
            }

            $payload["attached_media[{$index}]"] = json_encode(['media_fbid' => $photo]);
        }

        return self::postId(self::post("{$page}/feed", $payload)->json('id'));
    }

    /**
     * @param  array<string, string>  $payload
     */
    private static function post(string $path, array $payload): Response
    {
        try {
            $response = Http::asForm()->connectTimeout(10)->timeout(60)->post(rtrim((string) config('trypost.platforms.facebook.graph_api'), '/').'/'.$path, $payload);
        } catch (ConnectionException) {
            throw new PagePublishException(__('content_plans.publish.error_unreachable'));
        }

        if ($response->failed()) {
            $code = (int) $response->json('error.code');
            $message = (string) ($response->json('error.message') ?? 'HTTP '.$response->status());

            throw new PagePublishException(
                __('content_plans.publish.error_facebook', ['message' => str_replace((string) ($payload['access_token'] ?? ''), '***', $message)]),
                retryable: ! in_array($code, self::FINAL_ERROR_CODES, true),
            );
        }

        return $response;
    }

    private static function postId(mixed $id): string
    {
        if (! is_string($id) || $id === '') {
            throw new PagePublishException(__('content_plans.publish.error_no_id'));
        }

        return $id;
    }
}
