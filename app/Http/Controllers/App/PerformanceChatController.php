<?php

declare(strict_types=1);

namespace App\Http\Controllers\App;

use App\Actions\Analytics\Performance\BuildPerformanceAdvisorContext;
use App\Actions\Analytics\Performance\BuildPerformanceCharts;
use App\Actions\Analytics\Performance\ReadPerformanceReport;
use App\Actions\ContentPlan\Module\GenerateMonthlyIdeas;
use App\Ai\Agents\PerformanceAdvisor;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\Insights\PerformanceChatRequest;
use App\Support\Analytics\AdvisorReply;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Laravel\Ai\Exceptions\AiException;
use Symfony\Component\HttpFoundation\Response;

/** The chatbot of the performance page: answers questions about the numbers the page shows. */
class PerformanceChatController extends Controller
{
    public function __invoke(
        PerformanceChatRequest $request,
        ReadPerformanceReport $reports,
        BuildPerformanceAdvisorContext $context,
        BuildPerformanceCharts $charts,
    ): JsonResponse {
        $user = $request->user();
        $workspace = $user->currentWorkspace;
        $this->authorize('view', $workspace);

        $gate = Gate::inspect('useAi', $workspace->account);

        if ($gate->denied()) {
            return response()->json(['message' => $gate->message()], Response::HTTP_PAYMENT_REQUIRED);
        }

        $validated = $request->validated();
        $channel = data_get($validated, 'channel');
        $days = (int) data_get($validated, 'days', 28);
        $report = $reports->execute($workspace, $channel, $days, $user->timezone ?? config('app.timezone'));

        $conversation = collect($validated['history'] ?? [])
            ->map(fn (array $turn): string => ($turn['role'] === 'user' ? 'User' : 'Assistant').': '.$turn['content'])
            ->implode("\n");

        $prompt = ($conversation !== '' ? "Conversation so far:\n{$conversation}\n\n" : '')."User: {$validated['message']}";

        [$provider, $model] = GenerateMonthlyIdeas::model();

        try {
            $reply = AdvisorReply::parse((string) (new PerformanceAdvisor($context->fromReport($report), $user->locale))->prompt(
                $prompt,
                provider: $provider,
                model: $model,
                timeout: 120,
            ));
        } catch (AiException|RequestException|ConnectionException) {
            return response()->json(['message' => __('performance.chat.error')], Response::HTTP_BAD_GATEWAY);
        }

        if (blank($reply->text)) {
            return response()->json(['message' => __('performance.chat.error')], Response::HTTP_BAD_GATEWAY);
        }

        return response()->json([
            'reply' => $reply->text,
            'charts' => $charts->execute($report, $reply->charts),
            'report_url' => $this->reportUrl($reply, $report['has_data'], $channel, $days),
            'review_url' => $this->reviewUrl($reply, $report['has_data'], $channel, $days),
            'follow_ups' => $reply->followUps,
        ]);
    }

    /** The Excel file of the period the answer reads, when the model offers it and there is something in it. */
    private function reportUrl(AdvisorReply $reply, bool $hasData, ?string $channel, int $days): ?string
    {
        if (! $reply->report || ! $hasData) {
            return null;
        }

        return route('app.insights.performance.report', array_filter(['channel' => $channel, 'days' => $days]));
    }

    /** The printable review of the same period, saved as a PDF from the browser. */
    private function reviewUrl(AdvisorReply $reply, bool $hasData, ?string $channel, int $days): ?string
    {
        if (! $reply->review || ! $hasData) {
            return null;
        }

        return route('app.insights.performance.review', array_filter(['channel' => $channel, 'days' => $days]));
    }
}
