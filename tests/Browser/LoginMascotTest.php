<?php

declare(strict_types=1);

function waitForMascotAt(mixed $page, string $place): void
{
    waitForState($page, "@login-mascot[data-place=\"{$place}\"]", 'getComputedStyle(element).opacity === "1"');
}

beforeEach(fn () => config(['trypost.self_hosted' => false]));

test('the mascot waits on the calendar although the email field has the focus', function () {
    $page = visit(route('login'))->resize(1440, 900);
    waitForMascotAt($page, 'board');

    letPageRun($page, 1500);

    $page->assertAttribute('@login-mascot', 'data-place', 'board')->assertNoJavaScriptErrors();
});

test('the mascot flies to the card, smaller, while someone fills in the form and back afterwards', function () {
    $page = visit(route('login'))->resize(1920, 1000);
    waitForMascotAt($page, 'board');
    waitForState($page, '@login-mascot', 'element.getBoundingClientRect().width > 300');

    $page->type('@login-email', 'someone@example.com');
    $page->click('@login-password');
    waitForMascotAt($page, 'card');
    waitForState($page, '@login-mascot', 'Math.round(element.getBoundingClientRect().width) === 160');

    pointerDownOn($page, '@auth-logo');
    waitForMascotAt($page, 'board');
    waitForState($page, '@login-mascot', 'element.getBoundingClientRect().width > 300');

    $page->assertNoJavaScriptErrors();
});

test('the mascot stays away on a phone', function () {
    $page = visit(route('login'))->resize(390, 844);
    waitFor($page, '@login-email');

    $page->click('@login-password');
    letPageRun($page, 1500);

    $page->assertMissing('@login-mascot')->assertNoJavaScriptErrors();
});
