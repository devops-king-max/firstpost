<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Insights;

use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerformanceChatRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required', Rule::in(['user', 'assistant'])],
            'history.*.content' => ['required', 'string', 'max:4000'],
            'channel' => ['nullable', 'uuid'],
            'days' => ['nullable', 'integer', Rule::in(BuildPerformanceDashboard::RANGES)],
        ];
    }
}
