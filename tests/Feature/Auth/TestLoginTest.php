<?php

declare(strict_types=1);

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->tester = User::factory()->create();
    $this->token = str_repeat('a1', 20);

    config([
        'trypost.test_login.email' => $this->tester->email,
        'trypost.test_login.password' => 'password',
        'trypost.test_login.token' => $this->token,
        'trypost.test_login.expires_at' => now()->addDays(14)->toIso8601String(),
    ]);
});

test('the link opens the login page filled in without signing anyone in', function () {
    $this->get(route('test-login', $this->token))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('email', $this->tester->email)
            ->where('password', 'password'));

    $this->assertGuest();
});

test('the plain login page never carries the test password', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login')->missing('password'));
});

test('a wrong token signs nobody in', function () {
    $this->get(route('test-login', 'wrong'))->assertNotFound();

    $this->assertGuest();
});

test('the link stops working once it expires', function () {
    $this->travel(15)->days();

    $this->get(route('test-login', $this->token))->assertNotFound();

    $this->assertGuest();
});

test('the link never expires without an expiry date', function (?string $expiresAt) {
    config(['trypost.test_login.expires_at' => $expiresAt]);

    $this->travel(5)->years();

    $this->get(route('test-login', $this->token))->assertOk();
})->with([null, '']);

test('the link is off while a setting is missing', function (string $setting) {
    config(["trypost.test_login.{$setting}" => null]);

    $this->get(route('test-login', $this->token))->assertNotFound();

    $this->assertGuest();
})->with(['email', 'password', 'token']);

test('the link is off when the test account no longer exists', function () {
    config(['trypost.test_login.email' => 'gone@example.com']);

    $this->get(route('test-login', $this->token))->assertNotFound();

    $this->assertGuest();
});

test('someone already signed in keeps their own account', function () {
    $other = User::factory()->create();

    $this->actingAs($other)->get(route('test-login', $this->token))->assertRedirect();

    $this->assertAuthenticatedAs($other);
});
