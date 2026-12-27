<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\AiImage\CopyAiImageToUploads;
use App\Actions\AiImage\CreateAiImage;
use App\Actions\AiImage\RetryAiImage;
use App\Enums\AiImage\Size;
use App\Enums\AiImage\Status;
use App\Http\Requests\App\AiImage\AiImageStatusRequest;
use App\Http\Requests\App\AiImage\ReviseAiImageRequest;
use App\Http\Requests\App\AiImage\StoreAiImageRequest;
use App\Http\Resources\App\AiImageResource;
use App\Http\Resources\App\MediaResource;
use App\Models\AiImage;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AiImageController extends Controller
{
    public function index(Request $request): Response
    {
        $workspace = $this->workspace($request);

        return Inertia::render('images/Index', [
            'images' => Inertia::scroll(fn (): AnonymousResourceCollection => AiImageResource::collection(
                AiImage::query()
                    ->whereBelongsTo($workspace)
                    ->with('workspace')
                    ->latest()
                    ->latest('id')
                    ->paginate((int) config('app.pagination.default')),
            )),
            'sizes' => Size::options(),
        ]);
    }

    public function store(StoreAiImageRequest $request): RedirectResponse
    {
        $workspace = $this->workspace($request);
        $this->authorize('useAi', $workspace->account);

        CreateAiImage::execute($workspace, $request->user(), $request->validated());

        return redirect()->route('app.images.index');
    }

    public function revise(ReviseAiImageRequest $request, AiImage $image): RedirectResponse
    {
        $workspace = $this->workspace($request, $image);
        $this->authorize('useAi', $workspace->account);
        abort_unless($image->status === Status::Ready, SymfonyResponse::HTTP_CONFLICT);

        CreateAiImage::execute($workspace, $request->user(), $request->validated(), $image);

        return redirect()->route('app.images.index');
    }

    public function retry(Request $request, AiImage $image): RedirectResponse
    {
        $workspace = $this->workspace($request, $image);
        $this->authorize('useAi', $workspace->account);

        RetryAiImage::execute($image);

        return redirect()->route('app.images.index');
    }

    /**
     * The images still being drawn, asked for by the page until they are done.
     */
    public function status(AiImageStatusRequest $request): AnonymousResourceCollection
    {
        $workspace = $this->workspace($request);

        return AiImageResource::collection(
            AiImage::query()->whereBelongsTo($workspace)->with('workspace')->findMany($request->validated('ids')),
        );
    }

    /**
     * A copy of the image as an upload, for the composer to put in a post.
     */
    public function copy(Request $request, AiImage $image): MediaResource
    {
        $workspace = $this->workspace($request, $image);
        abort_unless($image->status === Status::Ready, SymfonyResponse::HTTP_CONFLICT);

        return MediaResource::make(CopyAiImageToUploads::execute($workspace, $image));
    }

    public function download(Request $request, AiImage $image): StreamedResponse
    {
        $this->workspace($request, $image);
        abort_unless($image->status === Status::Ready, SymfonyResponse::HTTP_NOT_FOUND);

        return Storage::disk((string) $image->disk)->download((string) $image->path, "{$image->id}.png");
    }

    public function destroy(Request $request, AiImage $image): RedirectResponse
    {
        $this->workspace($request, $image);
        abort_unless($image->isDeletableBy($request->user()), SymfonyResponse::HTTP_FORBIDDEN);

        $image->delete();

        return redirect()->route('app.images.index');
    }

    /**
     * The current workspace, once the feature is set up, the member may use it and the image is the workspace's own.
     */
    private function workspace(Request $request, ?AiImage $image = null): Workspace
    {
        abort_unless((bool) config('trypost.image_studio.enabled'), SymfonyResponse::HTTP_NOT_FOUND);

        $workspace = $request->user()->currentWorkspace;
        $this->authorize('createPost', $workspace);

        if ($image !== null) {
            abort_unless($image->workspace_id === $workspace->id, SymfonyResponse::HTTP_NOT_FOUND);
        }

        return $workspace;
    }
}
