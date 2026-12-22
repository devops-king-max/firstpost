<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Approval;

use App\Actions\ContentPlan\Module\Review\SubmitContentPlanReview;
use Illuminate\Foundation\Http\FormRequest;

class DecidePlanPostRequest extends FormRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'feedback' => [
                $this->route('decision') === 'reject' ? 'required' : 'nullable',
                'string',
                'max:'.SubmitContentPlanReview::FEEDBACK_MAX,
            ],
        ];
    }
}
