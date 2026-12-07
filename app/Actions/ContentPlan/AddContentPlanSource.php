<?php

declare(strict_types=1);

namespace App\Actions\ContentPlan;

use App\Enums\SocialAccount\Platform;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Models\ContentPlanSource;
use App\Models\SocialAccount;
use App\Models\Workspace;
use App\Support\ContentPlan\GoogleSheetUrl;

/**
 * Registers a Google Sheet tab as a content plan for one Facebook Page channel
 * of the workspace. Registering the same tab again moves it to the given channel.
 */
class AddContentPlanSource
{
    public static function execute(Workspace $workspace, string $sheetUrl, SocialAccount $account, ?string $name = null): ContentPlanSource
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
            ],
        );
    }

    private static function name(?string $name, SocialAccount $account): string
    {
        if (filled($name)) {
            return $name;
        }

        return "{$account->display_name} content plan";
    }
}
