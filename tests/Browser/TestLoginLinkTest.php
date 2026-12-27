<?php

declare(strict_types=1);

use App\Models\User;

test('the test account link fills in the login form and signs in only after the button', function () {
    $tester = User::factory()->create();
    $token = str_repeat('a1', 20);

    config([
        'trypost.test_login.email' => $tester->email,
        'trypost.test_login.password' => 'password',
        'trypost.test_login.token' => $token,
        'trypost.test_login.expires_at' => now()->addDay()->toIso8601String(),
    ]);

    $page = visit(route('test-login', $token));

    waitForState($page, '@login-email', "element.value === '{$tester->email}'");
    waitForState($page, '@login-password', "element.value === 'password' && element.type === 'password'");
    $this->assertGuest();

    $page->click('@login-submit');

    waitForGone($page, '@login-submit');
    $this->assertAuthenticatedAs($tester);

    $page->assertNoJavaScriptErrors();
});
