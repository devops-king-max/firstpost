<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Approval;

use App\Actions\ContentPlan\Module\Review\SubmitContentPlanReview;
use App\Http\Controllers\App\ApprovalController;
use App\Support\AiPromptRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApproveSelectedRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.kind' => ['required', Rule::in(['idea', 'post', 'plan'])],
            'items.*.id' => ['required', 'uuid'],
            'items.*.title' => ['nullable', 'string', 'max:255'],
            'items.*.body' => ['nullable', 'string', 'max:'.AiPromptRules::PROMPT_MAX_LENGTH],
            'items.*.feedback' => Rule::forEach(fn (mixed $value, string $attribute): array => [
                'nullable',
                'string',
                'max:'.$this->feedbackMax($attribute),
            ]),
        ];
    }

    private function feedbackMax(string $attribute): int
    {
        if ($this->input(str_replace('.feedback', '.kind', $attribute)) === 'plan') {
            return SubmitContentPlanReview::FEEDBACK_MAX;
        }

        return ApprovalController::FEEDBACK_MAX;
    }
}
