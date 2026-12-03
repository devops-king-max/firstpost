<?php

declare(strict_types=1);

use App\Http\Controllers\IdeaApprovalDecisionController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/webhook.php';
require __DIR__.'/well-known.php';
require __DIR__.'/auth.php';
require __DIR__.'/app.php';

// Signed links from the idea approval email; the approver needs no account.
Route::middleware(['signed', 'throttle:30,1'])->group(function () {
    Route::get('/idea-approvals/{idea}/{decision}', [IdeaApprovalDecisionController::class, 'show'])
        ->whereUuid('idea')->whereIn('decision', ['approve', 'reject'])->name('ideas.approval.show');
    Route::post('/idea-approvals/{idea}/{decision}', [IdeaApprovalDecisionController::class, 'decide'])
        ->whereUuid('idea')->whereIn('decision', ['approve', 'reject'])->name('ideas.approval.decide');
});
