<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * An admin creates someone's account directly instead of inviting them: the user
 * joins the admin's account in the picked workspaces with the picked access, signs
 * in with a password the app generates, and must replace it at the first sign-in.
 * The password is returned once and never stored in plain text.
 */
class CreateMemberAccount
{
    public const PASSWORD_LENGTH = 16;

    /**
     * @param  array{name: string, email: string, is_admin: bool, requires_approval: bool}  $data
     * @param  list<string>  $workspaceIds  workspaces of $creator's account they may add people to
     * @return array{user: User, password: string}
     */
    public static function execute(User $creator, array $data, array $workspaceIds): array
    {
        $password = Str::password(self::PASSWORD_LENGTH, symbols: false);

        $user = DB::transaction(function () use ($creator, $data, $workspaceIds, $password): User {
            $workspaces = Workspace::query()
                ->whereIn('id', $workspaceIds)
                ->where('account_id', $creator->account_id)
                ->get();

            $user = new User([
                'name' => data_get($data, 'name'),
                'email' => data_get($data, 'email'),
                'password' => $password,
                'email_verified_at' => now(),
                'account_id' => $creator->account_id,
                'current_workspace_id' => $workspaces->first()?->id,
                'locale' => $creator->locale,
                'timezone' => $creator->timezone,
                'time_format' => $creator->time_format,
                'week_starts_on' => $creator->week_starts_on,
            ]);
            $user->forceFill(['must_change_password' => true])->save();

            foreach ($workspaces as $workspace) {
                $workspace->members()->attach($user->id, [
                    'is_admin' => (bool) data_get($data, 'is_admin'),
                    'requires_approval' => (bool) data_get($data, 'requires_approval'),
                ]);
            }

            return $user;
        });

        return ['user' => $user, 'password' => $password];
    }
}
