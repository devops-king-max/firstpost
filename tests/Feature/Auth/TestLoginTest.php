<?php

declare(strict_types=1);

use App\Models\User;

beforeEach(function () {
    $this->tester = User::factory()->create();
    $this->token = str_repeat('a1', 20);

    config([
        'trypost.test_login.email' => $this->tester->email,
        'trypost.test_login.token' => $this->token,
        'trypost.test_login.expires_at' => now()->addDays(14)->toIso8601String(),
    ]);
});

test('the link signs a guest in to the test account', function () {
    $this->get(route('test-login', $this->token))->assertRedirect(route('app.calendar'));

    $this->assertAuthenticatedAs($this->tester);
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

test('the link is off while a setting is missing', function (string $setting) {
    config(["trypost.test_login.{$setting}" => null]);

    $this->get(route('test-login', $this->token))->assertNotFound();

    $this->assertGuest();
})->with(['email', 'token', 'expires_at']);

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
