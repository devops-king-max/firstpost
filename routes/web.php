<?php

declare(strict_types=1);

use App\Http\Controllers\ContentPlanReviewController;
use App\Http\Controllers\TrackedLinkController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/webhook.php';
require __DIR__.'/well-known.php';
require __DIR__.'/auth.php';
require __DIR__.'/app.php';

// The boss's content plan review, opened from the email without signing in.
Route::middleware('signed')->group(function () {
    Route::get('content-review/{review}', [ContentPlanReviewController::class, 'show'])->whereUuid('review')->name('content-plan-review.show');
    Route::post('content-review/{review}', [ContentPlanReviewController::class, 'submit'])->whereUuid('review')->name('content-plan-review.submit');
});

// Short links put into published posts: count the visit by source, then redirect.
Route::get('l/{code}', TrackedLinkController::class)
    ->where('code', '[a-z0-9]{4,16}')
    ->middleware('throttle:240,1')
    ->name('tracked-link');
