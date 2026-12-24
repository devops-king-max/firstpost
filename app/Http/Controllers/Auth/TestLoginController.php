<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs a tester in to the one test account from a link or QR code, without a password. The account, the link's
 * token and its last moment all come from the config (`trypost.test_login`), so the link never opens another
 * account and stops working when it expires or its token is changed or removed.
 */
class TestLoginController extends Controller
{
    public function __invoke(Request $request, string $token): RedirectResponse
    {
        abort_unless($this->opens($token), Response::HTTP_NOT_FOUND);

        $user = User::query()->where('email', config('trypost.test_login.email'))->firstOrFail();

        Auth::guard('web')->login($user);

        $request->session()->regenerate();

        return redirect()->route('app.calendar');
    }

    private function opens(string $token): bool
    {
        $expected = config('trypost.test_login.token');
        $expiresAt = config('trypost.test_login.expires_at');

        if (blank($expected) || blank($expiresAt) || blank(config('trypost.test_login.email'))) {
            return false;
        }

        if (! hash_equals((string) $expected, $token)) {
            return false;
        }

        return Carbon::parse($expiresAt)->isFuture();
    }
}
