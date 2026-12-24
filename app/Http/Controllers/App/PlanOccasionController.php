<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Occasion\ListBuiltInOccasions;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ContentPlan\StorePlanOccasionRequest;
use App\Http\Requests\App\ContentPlan\UpdatePlanOccasionRequest;
use App\Models\BrandProfile;
use App\Models\PlanOccasion;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The dated occasions the content plan is written around.
 */
class PlanOccasionController extends Controller
{
    public function index(Request $request): Response
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        $saved = PlanOccasion::query()->where('workspace_id', $workspace->id);

        $occasions = (clone $saved)
            ->orderBy('date')
            ->orderBy('id')
            ->paginate((int) config('app.pagination.default'))
            ->through(fn (PlanOccasion $occasion): array => [
                'id' => $occasion->id,
                'name' => $occasion->name,
                'date' => $occasion->date->toDateString(),
                'repeats_yearly' => $occasion->repeats_yearly,
                'note' => $occasion->note,
                'brand_profile_id' => $occasion->brand_profile_id,
            ]);

        return Inertia::render('content-plans/Occasions', [
            'occasions' => Inertia::scroll(fn () => $occasions),
            'hasData' => $saved->exists(),
            'brands' => BrandProfile::query()->where('workspace_id', $workspace->id)->orderBy('name')->get(['id', 'name']),
            'builtins' => ListBuiltInOccasions::upcoming(CarbonImmutable::now($request->user()->timezone))->map(fn (array $occasion): array => [
                ...$occasion,
                'date' => data_get($occasion, 'date')->toDateString(),
            ]),
        ]);
    }

    public function store(StorePlanOccasionRequest $request): RedirectResponse
    {
        PlanOccasion::query()->create([
            ...$request->validated(),
            'workspace_id' => $request->user()->currentWorkspace->id,
        ]);

        return back();
    }

    public function update(UpdatePlanOccasionRequest $request, PlanOccasion $occasion): RedirectResponse
    {
        $occasion->update($request->validated());

        return back();
    }

    public function destroy(Request $request, PlanOccasion $occasion): RedirectResponse
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);
        abort_unless($occasion->workspace_id === $workspace->id, 404);

        $occasion->delete();

        return back();
    }
}
