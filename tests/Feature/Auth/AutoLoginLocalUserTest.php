<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Uri;

beforeEach(function () {
    $this->user = User::factory()->create();
    $workspace = Workspace::factory()->create(['user_id' => $this->user->id]);
    $this->user->update(['current_workspace_id' => $workspace->id]);
    config(['trypost.auto_login_email' => $this->user->email]);
});

function pageOn(string $host): string
{
    return (string) Uri::of(route('app.content-plans.index'))->withHost($host);
}

test('the local user is signed in when the app is opened on this computer', function () {
    $this->app['env'] = 'local';

    $this->get(pageOn('localhost'))->assertOk();

    $this->assertAuthenticatedAs($this->user);
});

test('a server still asks for the password', function (string $environment, string $host) {
    $this->app['env'] = $environment;

    $this->get(pageOn($host))->assertRedirect();

    $this->assertGuest();
})->with([
    'production' => ['production', 'localhost'],
    'another host' => ['local', 'firstpost.vn'],
]);
