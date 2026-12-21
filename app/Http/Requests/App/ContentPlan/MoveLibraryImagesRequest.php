<?php

declare(strict_types=1);

namespace App\Http\Requests\App\ContentPlan;

use Illuminate\Foundation\Http\FormRequest;

class MoveLibraryImagesRequest extends FormRequest
{
    public const int MAX_IMAGES = 500;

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
            'ids' => ['required', 'array', 'min:1', 'max:'.self::MAX_IMAGES],
            'ids.*' => ['required', 'uuid', 'distinct'],
            'item_id' => ['nullable', 'uuid'],
        ];
    }
}
