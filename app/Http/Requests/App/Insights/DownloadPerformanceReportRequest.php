<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Insights;

use App\Actions\Analytics\Performance\BuildPerformanceDashboard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DownloadPerformanceReportRequest extends FormRequest
{
    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'channel' => ['nullable', 'uuid'],
            'days' => ['nullable', 'integer', Rule::in(BuildPerformanceDashboard::RANGES)],
        ];
    }
}
