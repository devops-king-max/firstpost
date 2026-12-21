<?php

declare(strict_types=1);

namespace App\Actions\Invite;

use App\Actions\AccessToken\RevokeMcpOAuthGrants;
use App\Actions\Auth\LogoutOtherSessions;
use App\Models\AccessToken;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * An admin gives a member a new password the app generates, for a member who lost
 * theirs: every session, API key and MCP grant of the member ends, and they must choose their own
 * password at the next sign-in. The password is returned once.
 */
class ResetMemberPassword
{
    public static function execute(User $member): string
    {
        $password = Str::password(CreateMemberAccount::PASSWORD_LENGTH, symbols: false);

        $member->forceFill([
            'password' => $password,
            'must_change_password' => true,
            'remember_token' => Str::random(60),
        ])->save();

        LogoutOtherSessions::execute($member, '');

        AccessToken::query()
            ->where('user_id', $member->id)
            ->personalAccessApiKey()
            ->where('revoked', false)
            ->update(['revoked' => true]);
        RevokeMcpOAuthGrants::forUser($member);

        return $password;
    }
}
