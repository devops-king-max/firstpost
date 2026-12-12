<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Analytics\Performance\BuildPerformanceAdvisorContext;
use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Ai\Agents\PerformanceAdvisor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Laravel\Ai\Exceptions\AiException;
use Symfony\Component\HttpFoundation\Response;

/** The chatbot of the performance page: answers questions about the numbers the page shows. */
class PerformanceChatController extends Controller
{
    public function __invoke(Request $request, BuildPerformanceAdvisorContext $context): JsonResponse
    {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        $gate = Gate::inspect('useAi', $workspace->account);

        if ($gate->denied()) {
            return response()->json(['message' => $gate->message()], Response::HTTP_PAYMENT_REQUIRED);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required', Rule::in(['user', 'assistant'])],
            'history.*.content' => ['required', 'string', 'max:4000'],
            'channel' => ['nullable', 'uuid'],
            'days' => ['nullable', 'integer', Rule::in(BuildPerformanceDashboard::RANGES)],
        ]);

        $data = $context->execute(
            $workspace,
            $validated['channel'] ?? null,
            (int) ($validated['days'] ?? 28),
            $user->timezone ?? config('app.timezone'),
        );

        $conversation = collect($validated['history'] ?? [])
            ->map(fn (array $turn): string => ($turn['role'] === 'user' ? 'User' : 'Assistant').': '.$turn['content'])
            ->implode("\n");

        $prompt = ($conversation !== '' ? "Conversation so far:\n{$conversation}\n\n" : '')."User: {$validated['message']}";

        [$provider, $model] = GenerateMonthlyIdeas::model();

        try {
            $reply = trim((string) (new PerformanceAdvisor($data, $user->locale))->prompt(
                $prompt,
                provider: $provider,
                model: $model,
                timeout: 120,
            ));
        } catch (AiException|RequestException|ConnectionException) {
            return response()->json(['message' => __('performance.chat.error')], Response::HTTP_BAD_GATEWAY);
        }

        if ($reply === '') {
            return response()->json(['message' => __('performance.chat.error')], Response::HTTP_BAD_GATEWAY);
        }

        return response()->json(['reply' => $reply]);
    }
}
