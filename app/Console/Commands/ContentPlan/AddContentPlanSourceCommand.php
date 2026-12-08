<?php

declare(strict_types=1);

namespace App\Console\Commands\ContentPlan;

use App\Actions\ContentPlan\AddContentPlanSource;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Models\SocialAccount;
use App\Models\Workspace;
use Illuminate\Console\Command;

class AddContentPlanSourceCommand extends Command
{
    protected $signature = 'content-plan:add
        {workspace : ID of the workspace}
        {sheet-url : Link to the Google Sheet tab (must carry its gid)}
        {social-account : ID of the Facebook Page channel the posts are planned for}
        {--name= : Name of the content plan}
        {--context= : What the brand is and does (industry, place, typical scenes), so the images fit the page}';

    protected $description = 'Register a public Google Sheet tab as a content plan imported into ideas';

    public function handle(): int
    {
        $workspace = Workspace::query()->find((string) $this->argument('workspace'));

        if ($workspace === null) {
            $this->error('Workspace not found.');

            return self::FAILURE;
        }

        $account = SocialAccount::query()->find((string) $this->argument('social-account'));

        if ($account === null) {
            $this->error('Channel not found.');

            return self::FAILURE;
        }

        try {
            $source = AddContentPlanSource::execute($workspace, (string) $this->argument('sheet-url'), $account, $this->option('name'), $this->option('context'));
        } catch (InvalidContentPlanException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Content plan {$source->id} registered: sheet {$source->sheet_id}, tab {$source->gid}. Run content-plan:sync --source={$source->id} to import it.");

        return self::SUCCESS;
    }
}
