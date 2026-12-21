<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth\Concerns;

use App\Models\Invite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Carries the invite id across the OAuth round-trip via session, mirroring
 * PreservesAttributionParameters.
 */
trait PreservesInvite
{
    private function storeInvite(Request $request): void
    {
        $request->session()->put('oauth_invite_id', $request->string('invite')->toString());
    }

    private function retrieveInvite(): ?string
    {
        return session()->pull('oauth_invite_id');
    }

    private function resolveInviteForRegistration(): ?Invite
    {
        return Invite::fromId($this->retrieveInvite());
    }

    /**
     * Mirrors the registration.enabled middleware: self-hosted requires a
     * real invite to register, so a stranger signing in with a social account
     * is sent back to login with the next step, not a bare 404.
     */
    private function registrationClosedRedirect(?Invite $invite, string $provider): ?RedirectResponse
    {
        if ((bool) config('trypost.self_hosted') && ! $invite) {
            return redirect()->route('login')->withErrors([
                'email' => __('auth.social_no_account', ['provider' => $provider]),
            ]);
        }

        return null;
    }

    private function inviteEmailMismatchRedirect(?Invite $invite, ?string $oauthEmail): ?RedirectResponse
    {
        if ($invite && ! $invite->isFor($oauthEmail)) {
            return redirect()->route('login')->withErrors([
                'email' => __('settings.members.flash.wrong_email'),
            ]);
        }

        return null;
    }
}
