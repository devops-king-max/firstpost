<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\AiImage\CreateAiImage;
use App\Actions\ContentPlan\Module\Image\AttachAiImage;
use App\Actions\ContentPlan\Module\Image\BuildAiImagePrompt;
use App\Actions\ContentPlan\Module\Image\StoreContentPlanImages;
use App\Enums\AiImage\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\ContentPlan\StorePlanAiImageRequest;
use App\Http\Resources\App\AiImageResource;
use App\Models\AiImage;
use App\Models\ContentPlanItem;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/** The "AI image" button of a plan post: draws from the post's text, then puts the chosen drawing on the post. */
class ContentPlanAiImageController extends Controller
{
    public function store(StorePlanAiImageRequest $request, ContentPlanItem $item): AiImageResource
    {
        $workspace = $this->workspace($request, $item);
        $this->authorize('useAi', $workspace->account);

        $prompt = BuildAiImagePrompt::execute($item);

        if ($prompt === '') {
            throw ValidationException::withMessages(['size' => __('content_plans.images.ai_need_content')]);
        }

        return AiImageResource::make(CreateAiImage::execute($workspace, $request->user(), [
            'prompt' => $prompt,
            'size' => $request->validated('size'),
        ]));
    }

    public function attach(Request $request, ContentPlanItem $item, AiImage $image): RedirectResponse
    {
        $workspace = $this->workspace($request, $item);
        abort_unless($image->workspace_id === $workspace->id, Response::HTTP_NOT_FOUND);
        abort_unless($image->status === Status::Ready, Response::HTTP_CONFLICT);

        $result = AttachAiImage::execute($item, $image);

        if ($result['full'] !== []) {
            throw ValidationException::withMessages(['images' => __('content_plans.library.full', ['code' => $item->code, 'max' => StoreContentPlanImages::MAX_PER_POST])]);
        }

        return back();
    }

    private function workspace(Request $request, ContentPlanItem $item): Workspace
    {
        abort_unless((bool) config('trypost.image_studio.enabled'), Response::HTTP_NOT_FOUND);

        $workspace = $request->user()->currentWorkspace;
        $this->authorize('createPost', $workspace);
        abort_unless($item->plan->workspace_id === $workspace->id, Response::HTTP_NOT_FOUND);

        if (! StoreContentPlanImages::attachable($item)) {
            throw ValidationException::withMessages(['images' => __('content_plans.images.published', ['code' => $item->code])]);
        }

        return $workspace;
    }
}
