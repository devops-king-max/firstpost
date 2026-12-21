<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LogoutOtherSessions;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Auth\ChangeRequiredPasswordRequest;
use App\Support\Auth\PasswordRequirements;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The first page a user sees after signing in with a password an admin was given
 * for them (`users.must_change_password`): they choose their own before anything
 * else. `EnsurePasswordChanged` sends them here.
 */
class RequiredPasswordChangeController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return redirect()->route('app.calendar');
        }

        return Inertia::render('auth/ChangePassword', [
            'email' => $request->user()->email,
            'passwordRequirements' => PasswordRequirements::checklist(),
        ]);
    }

    public function update(ChangeRequiredPasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
            'must_change_password' => false,
        ])->save();

        $request->session()->regenerate();

        // Whoever saw the temporary password must lose access.
        LogoutOtherSessions::execute($request->user(), $request->session()->getId());

        return redirect()->intended(route('app.calendar'))
            ->with('flash.success', __('settings.flash.password_updated'));
    }
}
