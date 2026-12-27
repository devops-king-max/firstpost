<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Auth\Registration;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/**
 * Opens the login page from a link or QR code with the email and password of the one test account already filled
 * in; the tester signs in with the button. The account, the link's token and its last moment, if it has one, all
 * come from the config (`trypost.test_login`), so the link never shows another account and stops working when its
 * token is changed or removed.
 */
class TestLoginController extends Controller
{
    public function __invoke(string $token): Response
    {
        abort_unless($this->opens($token), HttpResponse::HTTP_NOT_FOUND);

        $user = User::query()->where('email', config('trypost.test_login.email'))->firstOrFail();

        return Inertia::render('auth/Login', [
            'email' => $user->email,
            'password' => config('trypost.test_login.password'),
            'canRegister' => Registration::enabled(),
        ]);
    }

    private function opens(string $token): bool
    {
        $expected = config('trypost.test_login.token');
        $expiresAt = config('trypost.test_login.expires_at');

        if (blank($expected)) {
            return false;
        }

        if (blank(config('trypost.test_login.email')) || blank(config('trypost.test_login.password'))) {
            return false;
        }

        if (! hash_equals((string) $expected, $token)) {
            return false;
        }

        if (blank($expiresAt)) {
            return true;
        }

        return Carbon::parse($expiresAt)->isFuture();
    }
}
