<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs the one user of this computer in without a password (`AUTO_LOGIN_EMAIL`).
 * Only in the local environment and only when the app is opened as localhost, so a
 * server keeps asking for the password even with the setting copied over.
 */
class AutoLoginLocalUser
{
    private const array LOCAL_HOSTS = ['localhost', '127.0.0.1'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->applies($request)) {
            $user = User::query()->where('email', config('trypost.auto_login_email'))->first();

            if ($user !== null) {
                Auth::login($user, remember: true);
            }
        }

        return $next($request);
    }

    private function applies(Request $request): bool
    {
        if (blank(config('trypost.auto_login_email')) || ! app()->environment('local')) {
            return false;
        }

        return in_array($request->getHost(), self::LOCAL_HOSTS, true) && Auth::guest();
    }
}
