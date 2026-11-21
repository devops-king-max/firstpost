<?php

declare(strict_types=1);

namespace App\Support\Auth;

/**
 * Whether the signup screen is reachable. The cloud always offers it; a
 * self-hosted install only when its operator opts in with
 * ALLOW_REGISTRATION, and a workspace invite opens the page either way
 * (see EnsureRegistrationEnabled).
 */
final class Registration
{
    public static function enabled(): bool
    {
        return ! config('trypost.self_hosted') || (bool) config('trypost.registration.allow');
    }
}
