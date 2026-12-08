<?php

declare(strict_types=1);

use App\Models\ContentPlanSource;
use App\Models\SocialAccount;

beforeEach(function () {
    $this->account = SocialAccount::factory()->facebook()->create();
    $this->workspace = $this->account->workspace;
});

test('it registers a sheet tab from a link copied from the browser', function (string $url) {
    $this->artisan('content-plan:add', [
        'workspace' => $this->workspace->id,
        'sheet-url' => $url,
        'social-account' => $this->account->id,
        '--name' => 'First Post plan',
    ])->assertSuccessful();

    $source = ContentPlanSource::query()->sole();

    expect($source->workspace_id)->toBe($this->workspace->id)
        ->and($source->social_account_id)->toBe($this->account->id)
        ->and($source->sheet_id)->toBe('1-GfzN7wR_hSL1ZRXD7nXBYWq5E-tX7PWC9wlt2KkAng')
        ->and($source->gid)->toBe('684239779')
        ->and($source->name)->toBe('First Post plan');
})->with([
    'gid in the fragment' => 'https://docs.google.com/spreadsheets/d/1-GfzN7wR_hSL1ZRXD7nXBYWq5E-tX7PWC9wlt2KkAng/edit#gid=684239779',
    'gid in the query' => 'https://docs.google.com/spreadsheets/d/1-GfzN7wR_hSL1ZRXD7nXBYWq5E-tX7PWC9wlt2KkAng/edit?gid=684239779#gid=684239779',
    'gviz link' => 'https://docs.google.com/spreadsheets/d/1-GfzN7wR_hSL1ZRXD7nXBYWq5E-tX7PWC9wlt2KkAng/gviz/tq?tqx=out:csv&gid=684239779',
]);

test('registering the same tab again does not duplicate it', function () {
    $url = 'https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit#gid=1559621354';
    $arguments = ['workspace' => $this->workspace->id, 'sheet-url' => $url, 'social-account' => $this->account->id];

    $this->artisan('content-plan:add', $arguments)->assertSuccessful();
    $this->artisan('content-plan:add', $arguments)->assertSuccessful();

    expect(ContentPlanSource::query()->count())->toBe(1);
});

test('it refuses a link that names no sheet or no tab', function (string $url, string $message) {
    $this->artisan('content-plan:add', [
        'workspace' => $this->workspace->id,
        'sheet-url' => $url,
        'social-account' => $this->account->id,
    ])->expectsOutputToContain($message)->assertFailed();

    expect(ContentPlanSource::query()->exists())->toBeFalse();
})->with([
    'no tab' => ['https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit', 'names no tab'],
    'not a sheet' => ['https://docs.google.com/document/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit#gid=1', 'Not a Google Sheet link'],
]);

test('it refuses a channel that is not a Facebook Page or belongs to another workspace', function () {
    $url = 'https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit#gid=1559621354';
    $linkedin = SocialAccount::factory()->linkedin()->create(['workspace_id' => $this->workspace->id]);
    $foreign = SocialAccount::factory()->facebook()->create();

    $this->artisan('content-plan:add', ['workspace' => $this->workspace->id, 'sheet-url' => $url, 'social-account' => $linkedin->id])
        ->expectsOutputToContain('Facebook Page channel')
        ->assertFailed();

    $this->artisan('content-plan:add', ['workspace' => $this->workspace->id, 'sheet-url' => $url, 'social-account' => $foreign->id])
        ->expectsOutputToContain('does not belong to this workspace')
        ->assertFailed();

    expect(ContentPlanSource::query()->exists())->toBeFalse();
});

test('a brand context given on registering is kept for the images, and registering again without one keeps it', function () {
    $url = 'https://docs.google.com/spreadsheets/d/1SzskHgRJ4pqH8hQ0cW1KTZne84COHIjD4MZ9nFGT1TQ/edit#gid=1559621354';
    $arguments = ['workspace' => $this->workspace->id, 'sheet-url' => $url, 'social-account' => $this->account->id];

    $this->artisan('content-plan:add', [...$arguments, '--context' => "  Boutique beach hotel in An Thới,\n south Phú Quốc  "])->assertSuccessful();
    $this->artisan('content-plan:add', $arguments)->assertSuccessful();

    expect(ContentPlanSource::query()->sole()->brand_context)->toBe('Boutique beach hotel in An Thới, south Phú Quốc');
});

test('content-plan:context sets and clears the brand context', function () {
    $source = ContentPlanSource::factory()->forAccount($this->account)->create(['brand_context' => null]);

    $this->artisan('content-plan:context', ['source' => $source->id, 'context' => 'Vietnamese marketing, PR and event agency'])
        ->expectsOutputToContain('saved')
        ->assertSuccessful();

    expect($source->fresh()->brand_context)->toBe('Vietnamese marketing, PR and event agency');

    $this->artisan('content-plan:context', ['source' => $source->id, 'context' => ' '])
        ->expectsOutputToContain('cleared')
        ->assertSuccessful();

    expect($source->fresh()->brand_context)->toBeNull();
});

test('content-plan:context refuses an unknown content plan', function () {
    $this->artisan('content-plan:context', ['source' => '01a24fc9-0000-7000-8000-000000000000', 'context' => 'Anything'])
        ->expectsOutputToContain('Content plan not found.')
        ->assertFailed();
});
