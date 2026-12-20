<?php

declare(strict_types=1);

namespace App\Http\Requests\App\ContentPlan;

use Illuminate\Foundation\Http\FormRequest;

class OrderPostImagesRequest extends FormRequest
{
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
            'ids' => ['required', 'array'],
            'ids.*' => ['uuid'],
        ];
    }
}
