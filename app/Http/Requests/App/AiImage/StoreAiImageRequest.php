<?php

declare(strict_types=1);

namespace App\Http\Requests\App\AiImage;

use App\Enums\AiImage\Size;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAiImageRequest extends FormRequest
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
            'size' => ['required', Rule::enum(Size::class)],
        ];
    }
}
