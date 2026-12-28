<?php

declare(strict_types=1);

namespace App\Http\Requests\App\ContentPlan;

use App\Enums\AiImage\Size;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlanAiImageRequest extends FormRequest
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
            'size' => ['required', Rule::enum(Size::class)],
        ];
    }
}
