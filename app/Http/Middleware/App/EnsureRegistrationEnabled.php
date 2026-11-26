<?php

declare(strict_types=1);

namespace App\Http\Middleware\App;

use App\Models\Invite;
use App\Support\Auth\Registration;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnsureRegistrationEnabled
{
    public function handle(Request $request, Closure $next): mixed
    {
        // The cloud runs an open signup. A self-hosted install keeps signup
        // closed unless its operator opts in, so a stranger cannot create an
        // account on someone else's instance; a workspace invite always opens
        // the page below.
        if (Registration::enabled()) {
            return $next($request);
        }

        // `query` covers the GET form; `input` covers the invite field posted
        // with the registration form (a hidden input, not a query param).
        $inviteId = $request->query('invite') ?? $request->input('invite') ?? $request->session()->get('pending_invite_id');

        if (is_string($inviteId) && Invite::fromId($inviteId) !== null) {
            $request->session()->put('pending_invite_id', $inviteId);

            return $next($request);
        }

        throw new NotFoundHttpException;
    }
}
