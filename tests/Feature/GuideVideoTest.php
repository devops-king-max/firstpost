<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Workspace;

beforeEach(function () {
    config([
        'trypost.self_hosted' => true,
        'trypost.guide_video.url' => 'https://media.example.com/guide.mp4',
    ]);

    $this->user = User::factory()->create();
    $workspace = Workspace::factory()->create([
        'account_id' => $this->user->account_id,
        'user_id' => $this->user->id,
    ]);
    $workspace->members()->attach($this->user->id, membershipPivot('admin'));
    $this->user->update(['current_workspace_id' => $workspace->id]);
});

test('the video guide opens by itself only for a user who signed up in the last days', function (int $daysAgo, bool $isNew) {
    $this->user->forceFill(['created_at' => now()->subDays($daysAgo)])->save();

    $this->actingAs($this->user->fresh())
        ->get(route('app.calendar'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('guideVideo.url', 'https://media.example.com/guide.mp4')
            ->where('guideVideo.for_new_user', $isNew));
})->with([
    'signed up today' => [0, true],
    'signed up long ago' => [30, false],
]);

test('there is no video guide without a video or before signing in', function () {
    $this->get(route('login'))
        ->assertInertia(fn ($page) => $page->where('guideVideo', null));

    config(['trypost.guide_video.url' => null]);

    $this->actingAs($this->user->fresh())
        ->get(route('app.calendar'))
        ->assertInertia(fn ($page) => $page->where('guideVideo', null));
});
