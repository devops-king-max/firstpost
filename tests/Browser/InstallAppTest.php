<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;

function installAppUser(): User
{
    config([
        'trypost.self_hosted' => true,
        'trypost.guide_video.url' => null,
    ]);

    $user = User::factory()->create();
    $workspace = Workspace::factory()->create([
        'account_id' => $user->account_id,
        'user_id' => $user->id,
    ]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    connectAiTo($user->fresh());

    return $user->fresh();
}

test('on an iPhone or iPad the install button opens the steps to add the app by hand', function () {
    $this->actingAs(installAppUser());

    $page = visit(route('app.calendar'))->on()->iPadPro()->resize(390, 844);
    waitFor($page, '@install-app-button');

    $page->click('@install-app-button');
    waitForOpen($page, '@install-app-guide');

    $page->assertSeeIn('@install-app-guide', __('install_app.guide.title'))
        ->assertSeeIn('@install-app-step-add', __('install_app.guide.steps.add'))
        ->click('@install-app-guide-close');
    waitForGone($page, '@install-app-guide');

    $page->assertNoJavaScriptErrors();
});

test('the install button shows once the browser offers its install prompt, and opens it', function () {
    $this->actingAs(installAppUser());

    $page = visit(route('app.calendar'))->resize(390, 844);
    waitFor($page, '@app-mobile-bar');
    letPageRun($page, 500);
    $page->assertMissing('@install-app-button');

    $page->script(<<<'JS'
        (() => {
            const event = new Event('beforeinstallprompt', { cancelable: true });

            event.prompt = () => {
                window.__installPrompted = true;

                return Promise.resolve();
            };
            event.userChoice = Promise.resolve({ outcome: 'accepted' });
            window.dispatchEvent(event);

            return true;
        })();
        JS);
    waitFor($page, '@install-app-button');

    $page->click('@install-app-button');
    waitForCondition($page, 'window.__installPrompted === true');
    waitForGone($page, '@install-app-button');

    $page->assertMissing('@install-app-guide')
        ->assertNoJavaScriptErrors();
});
