<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Module\ScoreBrandSchedule;
use App\Enums\SocialAccount\Platform;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Http\Controllers\Controller;
use App\Models\BrandProfile;
use App\Models\SocialAccount;
use App\Models\Workspace;
use App\Support\ContentPlan\GoogleSheetUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "Hồ sơ thương hiệu": what the AI must know about a brand to plan and write its posts.
 */
class BrandProfileController extends Controller
{
    public function index(Request $request, ScoreBrandSchedule $scoreBrandSchedule): Response
    {
        $workspace = $this->workspace($request);
        $brands = BrandProfile::query()->where('workspace_id', $workspace->id)->orderBy('name')->get();
        $brand = $brands->firstWhere('id', $request->query('brand')) ?? $brands->first();

        return Inertia::render('content-plans/Brands', [
            'brands' => $brands->map(fn (BrandProfile $item): array => ['id' => $item->id, 'name' => $item->name])->values(),
            'brand' => $brand?->only([
                'id', 'name', 'social_account_id', 'description', 'services', 'audience', 'pillars', 'tone', 'taboos',
                'hotline', 'website', 'contact_email', 'address', 'signature_style', 'hashtags', 'default_schedule', 'approver_email', 'sheet_url', 'timezone',
            ]),
            'channels' => SocialAccount::query()->where('workspace_id', $workspace->id)->where('platform', Platform::Facebook)
                ->get()->map(fn (SocialAccount $account): array => ['id' => $account->id, 'name' => (string) $account->accountDisplayName()])->values(),
            'scheduleScores' => Inertia::defer(function () use ($brand, $scoreBrandSchedule): array {
                if ($brand === null) {
                    return [];
                }

                return $scoreBrandSchedule->execute($brand);
            }),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $workspace = $this->workspace($request);
        $validated = $request->validate(['name' => ['required', 'string', 'max:120']]);

        $brand = BrandProfile::query()->create(['workspace_id' => $workspace->id, 'name' => $validated['name']]);

        return to_route('app.content-plans.brands', ['brand' => $brand->id]);
    }

    public function update(Request $request, BrandProfile $brand): RedirectResponse
    {
        $workspace = $this->workspace($request);
        abort_unless($brand->workspace_id === $workspace->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'social_account_id' => ['nullable', 'uuid', Rule::exists('social_accounts', 'id')->where('workspace_id', $workspace->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'services' => ['nullable', 'string', 'max:5000'],
            'audience' => ['nullable', 'string', 'max:5000'],
            'pillars' => ['nullable', 'array', 'max:10'],
            'pillars.*.code' => ['required', 'string', 'max:10'],
            'pillars.*.name' => ['required', 'string', 'max:120'],
            'pillars.*.color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'pillars.*.share' => ['nullable', 'integer', 'between:0,100'],
            'tone' => ['nullable', 'string', 'max:5000'],
            'taboos' => ['nullable', 'string', 'max:5000'],
            'hotline' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:1000'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'signature_style' => ['sometimes', Rule::in(['vi', 'en'])],
            'hashtags' => ['nullable', 'string', 'max:1000'],
            'default_schedule' => ['nullable', 'array', 'max:14'],
            'default_schedule.*.day' => ['required', 'integer', 'between:0,6'],
            'default_schedule.*.time' => ['required', 'date_format:H:i'],
            'approver_email' => ['nullable', 'email', 'max:255'],
            'sheet_url' => ['nullable', 'url', 'max:1000'],
            'timezone' => ['required', 'timezone:all'],
        ]);

        if (filled($validated['sheet_url'] ?? null)) {
            try {
                GoogleSheetUrl::parse($validated['sheet_url']);
            } catch (InvalidContentPlanException $exception) {
                throw ValidationException::withMessages(['sheet_url' => $exception->getMessage()]);
            }
        }

        $brand->update($validated);

        return back()->with('flash.success', __('content_plans.brand.saved'));
    }

    private function workspace(Request $request): Workspace
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);

        return $workspace;
    }
}
