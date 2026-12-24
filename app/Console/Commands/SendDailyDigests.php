<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Approval\ListReviewers;
use App\Jobs\SendDailyDigest;
use App\Models\BrandProfile;
use App\Models\User;
use App\Models\Workspace;
use App\Support\Timezone;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

/**
 * Every quarter hour: queues the morning digest of every approver whose own clock reads the send hour. The job sends
 * one per local day, so the later runs of that hour are retries for a missed one.
 */
class SendDailyDigests extends Command
{
    public const int SEND_HOUR = 7;

    protected $signature = 'digest:send-daily';

    protected $description = 'Send the morning digest to approvers whose local time is 7 o\'clock';

    public function handle(): int
    {
        $queued = 0;

        Workspace::query()
            ->with('account.subscriptions')
            ->where(fn (Builder $workspace): Builder => $workspace
                ->whereNotNull('idea_approver_email')
                ->orWhereIn('id', BrandProfile::query()->whereNotNull('approver_email')->select('workspace_id')))
            ->chunkById(100, function ($workspaces) use (&$queued): void {
                foreach ($workspaces as $workspace) {
                    $queued += $this->queueFor($workspace);
                }
            });

        $this->info("{$queued} digest(s) queued.");

        return self::SUCCESS;
    }

    private function queueFor(Workspace $workspace): int
    {
        if (! $workspace->account?->hasAppAccess()) {
            return 0;
        }

        $due = ListReviewers::execute($workspace)
            ->filter(fn (User $user): bool => now(Timezone::normalize($user->timezone))->hour === self::SEND_HOUR);

        $due->each(fn (User $user) => SendDailyDigest::dispatch($user, $workspace));

        return $due->count();
    }
}
