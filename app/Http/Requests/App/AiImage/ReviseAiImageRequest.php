<?php

declare(strict_types=1);

namespace App\Http\Requests\App\AiImage;

use Illuminate\Foundation\Http\FormRequest;

class ReviseAiImageRequest extends FormRequest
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
            'prompt' => ['required', 'string', 'max:2000'],
        ];
    }
}
