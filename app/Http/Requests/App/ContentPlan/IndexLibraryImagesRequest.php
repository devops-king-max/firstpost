<?php

declare(strict_types=1);

namespace App\Http\Requests\App\ContentPlan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexLibraryImagesRequest extends FormRequest
{
    public const string BRAND_NONE = 'none';

    public const string STATUS_ATTACHED = 'attached';

    public const string STATUS_WAITING = 'waiting';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', Rule::anyOf([['uuid'], [Rule::in([self::BRAND_NONE])]])],
            'month' => ['nullable', 'date_format:Y-m'],
            'status' => ['nullable', Rule::in([self::STATUS_ATTACHED, self::STATUS_WAITING])],
        ];
    }
}
