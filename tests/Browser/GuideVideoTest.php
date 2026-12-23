<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;

function guideVideoUser(array $attributes = []): User
{
    config([
        'trypost.self_hosted' => true,
        'trypost.guide_video.url' => asset('images/firstpost/icon.png'),
    ]);

    $user = User::factory()->create($attributes);
    $workspace = Workspace::factory()->create([
        'account_id' => $user->account_id,
        'user_id' => $user->id,
    ]);
    $workspace->members()->attach($user->id, membershipPivot('admin'));
    $user->update(['current_workspace_id' => $workspace->id]);
    connectAiTo($user->fresh());

    return $user->fresh();
}

test('a new user sees the video guide first, and skipping it keeps it closed on the next page', function () {
    $user = guideVideoUser();
    $this->actingAs($user);

    $page = visit(route('app.calendar'))->resize(1280, 900);
    waitForOpen($page, '@guide-video-dialog');

    $page->assertSeeIn('@guide-video-dialog', __('guide_video.title'))
        ->click('@guide-video-skip');
    waitForGone($page, '@guide-video-dialog');

    expect(browserStorageItem($page, $user, 'guideVideo.seen'))->toBeTrue();

    $page->navigate(route('app.posts.index'));
    waitForPath($page, route('app.posts.index', absolute: false));
    waitFor($page, '@app-header');
    letPageRun($page, 500);

    $page->assertMissing('@guide-video-dialog')
        ->assertNoJavaScriptErrors();
});

test('watching the video guide swaps its buttons for close', function () {
    $this->actingAs(guideVideoUser());

    $page = visit(route('app.calendar'))->resize(1280, 900);
    waitForOpen($page, '@guide-video-dialog');

    $page->click('@guide-video-watch');
    waitFor($page, '@guide-video-close');

    $page->assertMissing('@guide-video-skip')
        ->click('@guide-video-close');
    waitForGone($page, '@guide-video-dialog');

    $page->assertNoJavaScriptErrors();
});

test('a user who signed up long ago opens the video guide from the Help menu only', function () {
    $this->actingAs(guideVideoUser(['created_at' => now()->subMonth()]));

    $page = visit(route('app.calendar'))->resize(1280, 900);
    waitFor($page, '@app-header');
    letPageRun($page, 500);
    $page->assertMissing('@guide-video-dialog');

    $page->click('@sidebar-workspace-menu');
    waitFor($page, '@sidebar-support-trigger');
    $page->hover('@sidebar-support-trigger');
    waitFor($page, '@sidebar-support-guide-video');
    $page->click('@sidebar-support-guide-video');
    waitForOpen($page, '@guide-video-dialog');

    $page->assertNoJavaScriptErrors();
});
