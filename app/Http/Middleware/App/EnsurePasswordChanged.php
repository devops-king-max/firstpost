<?php

declare(strict_types=1);

namespace App\Http\Middleware\App;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A user signed in with the password an admin was given for them may do nothing
 * but choose their own (and sign out) until they have.
 */
class EnsurePasswordChanged
{
    /**
     * The routes such a user may still reach.
     *
     * @var list<string>
     */
    private const ALLOWED_ROUTES = [
        'password.change',
        'password.change.update',
        'logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->must_change_password) {
            return $next($request);
        }

        if ($request->routeIs(...self::ALLOWED_ROUTES)) {
            return $next($request);
        }

        if ($request->expectsJson() && ! $request->header('X-Inertia')) {
            abort(Response::HTTP_FORBIDDEN, __('auth.change_password.required'));
        }

        return redirect()->route('password.change');
    }
}
