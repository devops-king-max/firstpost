<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\ContentPlan\Module\RefreshTopPost;
use App\Exceptions\ContentPlan\InvalidContentPlanException;
use App\Http\Controllers\Controller;
use App\Models\AnalyticsPublication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TopPostRefreshController extends Controller
{
    public function store(Request $request, AnalyticsPublication $publication): JsonResponse
    {
        $workspace = $request->user()->currentWorkspace;
        $this->authorize('view', $workspace);
        abort_unless($publication->workspace_id === $workspace->id, Response::HTTP_NOT_FOUND);

        set_time_limit(RefreshTopPost::AI_TIMEOUT_SECONDS + 20);

        try {
            $item = RefreshTopPost::execute($publication);
        } catch (InvalidContentPlanException $exception) {
            throw ValidationException::withMessages($this->refusal($publication, $exception->getMessage()));
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages(['publication' => __('post_refresh.errors.failed')]);
        }

        return response()->json([
            'publish_at' => $item->publish_at?->toIso8601String(),
            'timezone' => $item->plan->brand->tz(),
            'plan_url' => RefreshTopPost::planUrl($item),
        ]);
    }

    /**
     * A post already in the plan also says where it is.
     *
     * @return array<string, string>
     */
    private function refusal(AnalyticsPublication $publication, string $message): array
    {
        $existing = RefreshTopPost::existingItem($publication);

        if ($existing === null) {
            return ['publication' => $message];
        }

        return ['publication' => $message, 'plan_url' => RefreshTopPost::planUrl($existing)];
    }
}
