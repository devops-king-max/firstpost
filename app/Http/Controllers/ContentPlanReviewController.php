<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ContentPlan\Module\Review\SubmitContentPlanReview;
use App\Models\ContentPlanReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The boss's review page, opened from the email's signed link without signing in.
 */
class ContentPlanReviewController extends Controller
{
    public function show(ContentPlanReview $review): View
    {
        $review->loadMissing(['plan.brand', 'sender']);
        app()->setLocale($review->sender?->preferredLocale() ?? 'vi');
        $brand = $review->plan->brand;

        return view('content-plans.review', [
            'review' => $review,
            'brand' => $brand,
            'month' => $review->plan->month->format('n/Y'),
            'state' => $review->state(),
            'pillars' => collect($brand->pillars ?? [])->keyBy('code'),
            'results' => $review->results ?? [],
            'remaining' => $review->unansweredCount(),
            'nothingDecided' => (bool) session('nothingDecided', false),
            'submitUrl' => $review->submitUrl(),
            'expires' => $review->expires_at->setTimezone($brand->tz())->format('d/m/Y'),
        ]);
    }

    public function submit(Request $request, ContentPlanReview $review): RedirectResponse
    {
        abort_unless($review->isOpen(), 410);

        $validated = $request->validate([
            'answers' => ['array'],
            'answers.*.approved' => ['nullable', 'boolean'],
            'answers.*.feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $decided = SubmitContentPlanReview::execute($review, $validated['answers'] ?? []);

        return redirect()->to($review->url())->with('nothingDecided', $decided === 0);
    }
}
