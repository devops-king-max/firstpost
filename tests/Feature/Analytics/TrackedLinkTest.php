<?php

declare(strict_types=1);

use App\Actions\Analytics\Performance\BuildLinkSources;
use App\Actions\Post\TrackLinksInContent;
use App\Models\Post;
use App\Models\SocialAccount;
use App\Models\TrackedLink;
use App\Models\TrackedLinkClick;
use App\Models\Workspace;
use App\Support\LinkSource;

function trackedLink(): TrackedLink
{
    $workspace = Workspace::factory()->create();
    $account = SocialAccount::factory()->facebook()->create(['workspace_id' => $workspace->id]);
    $post = Post::factory()->forAccount($account)->create(['content' => 'Xem tại https://example.com/uu-dai']);

    return TrackedLink::query()->create([
        'workspace_id' => $workspace->id,
        'social_account_id' => $account->id,
        'post_id' => $post->id,
        'code' => 'abc1234',
        'destination_url' => 'https://example.com/uu-dai',
    ]);
}

test('referrers are sorted into sources', function (?string $referrer, string $source) {
    expect(LinkSource::classify($referrer))->toBe($source);
})->with([
    [null, 'direct'],
    ['', 'direct'],
    ['https://l.facebook.com/l.php?u=x', 'facebook'],
    ['https://m.facebook.com/', 'facebook'],
    ['https://www.messenger.com/t/1', 'messenger'],
    ['https://l.instagram.com/', 'instagram'],
    ['https://chat.zalo.me/', 'zalo'],
    ['https://www.google.com.vn/', 'google'],
    ['https://news.example.org/a', 'other_site'],
]);

test('the short link counts a visit and redirects to the destination', function () {
    $link = trackedLink();

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone)', 'Referer' => 'https://l.facebook.com/'])
        ->get('/l/abc1234')
        ->assertRedirect('https://example.com/uu-dai');

    $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (iPhone)', 'Referer' => ''])->get('/l/abc1234');

    expect(TrackedLinkClick::query()->where('tracked_link_id', $link->id)->pluck('source')->sort()->values()->all())
        ->toBe(['direct', 'facebook']);
});

test('link preview crawlers are redirected but not counted', function () {
    $link = trackedLink();

    $this->withHeaders(['User-Agent' => 'facebookexternalhit/1.1'])
        ->get('/l/abc1234')
        ->assertRedirect('https://example.com/uu-dai');

    expect($link->clicks()->count())->toBe(0);
});

test('an unknown code is a 404', function () {
    $this->get('/l/zzzzzzz')->assertNotFound();
});

test('links in a caption are swapped for short links only when the app is public', function () {
    $link = trackedLink();
    $post = $link->post;
    $content = 'Xem tại https://example.com/uu-dai, và https://facebook.com/firstpost.';

    config(['trypost.link_tracking.base_url' => 'http://localhost:8000']);
    expect(app(TrackLinksInContent::class)->execute($post, $content))->toBe($content);

    config(['trypost.link_tracking.base_url' => 'https://app.firstpost.vn']);
    $tracked = app(TrackLinksInContent::class)->execute($post, $content);

    expect($tracked)->toBe('Xem tại https://app.firstpost.vn/l/abc1234, và https://facebook.com/firstpost.');

    // Publishing again reuses the same short link.
    expect(app(TrackLinksInContent::class)->execute($post, $content))->toBe($tracked)
        ->and(TrackedLink::query()->where('post_id', $post->id)->count())->toBe(1);
});

test('sources of the period are totalled per source', function () {
    $link = trackedLink();

    foreach (['facebook', 'facebook', 'direct'] as $source) {
        TrackedLinkClick::query()->create(['tracked_link_id' => $link->id, 'source' => $source, 'clicked_at' => now()->subDay()]);
    }

    $result = app(BuildLinkSources::class)->execute(
        Workspace::query()->find($link->workspace_id),
        collect([$link->social_account_id]),
        7,
        'UTC',
    );

    expect($result['total'])->toBe(3)
        ->and($result['sources'][0])->toMatchArray(['source' => 'facebook', 'count' => 2, 'pct' => 66.7])
        ->and($result['links'][0])->toMatchArray(['url' => 'https://example.com/uu-dai', 'clicks' => 3]);
});
