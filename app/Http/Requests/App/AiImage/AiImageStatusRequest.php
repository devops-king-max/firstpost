<?php

declare(strict_types=1);

namespace App\Http\Requests\App\AiImage;

use Illuminate\Foundation\Http\FormRequest;

class AiImageStatusRequest extends FormRequest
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
            'ids' => ['required', 'array', 'max:50'],
            'ids.*' => ['uuid'],
        ];
    }
}
