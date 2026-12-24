<?php

declare(strict_types=1);

namespace App\Http\Requests\App\ContentPlan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlanOccasionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('view', $this->user()->currentWorkspace);
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date_format:Y-m-d'],
            'repeats_yearly' => ['required', 'boolean'],
            'note' => ['nullable', 'string', 'max:500'],
            'brand_profile_id' => ['nullable', 'uuid', Rule::exists('brand_profiles', 'id')->where('workspace_id', $this->user()->currentWorkspace->id)],
        ];
    }
}
