<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Enums\SocialAccount\Platform;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Models\ContentPlanSource;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Illuminate\Support\Str;
use App\Support\ContentPlan\GoogleSheetUrl;

/**
 * Registers a Google Sheet tab as a content plan for one Facebook Page channel
 * of the workspace. Registering the same tab again moves it to the given channel.
 * A brand context, when given, describes the brand for the images; without one the stored context stays.
 */
class AddContentPlanSource
{
    public static function execute(Workspace $workspace, string $sheetUrl, SocialAccount $account, ?string $name = null, ?string $brandContext = null): ContentPlanSource
    {
        if ($account->workspace_id !== $workspace->id) {
            throw new InvalidContentPlanException('The channel does not belong to this workspace.');
        }

        if ($account->platform !== Platform::Facebook) {
            throw new InvalidContentPlanException('A content plan is imported for a Facebook Page channel.');
        }

        $sheet = GoogleSheetUrl::parse($sheetUrl);

        return $workspace->contentPlanSources()->updateOrCreate(
            ['sheet_id' => data_get($sheet, 'sheet_id'), 'gid' => data_get($sheet, 'gid')],
            [
                'social_account_id' => $account->id,
                'name' => self::name($name, $account),
                ...self::brandContext($brandContext),
            ],
        );
    }

    /**
     * @return array{brand_context?: string}
     */
    private static function brandContext(?string $brandContext): array
    {
        if (blank($brandContext)) {
            return [];
        }

        return ['brand_context' => Str::squish($brandContext)];
    }

    private static function name(?string $name, SocialAccount $account): string
    {
        if (filled($name)) {
            return $name;
        }

        return "{$account->display_name} content plan";
    }
}
