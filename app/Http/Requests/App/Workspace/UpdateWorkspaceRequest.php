<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Workspace;

use App\Models\Workspace;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkspaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'idea_approver_email' => ['nullable', 'email', 'max:255'],
            'require_boss_approval' => ['sometimes', 'boolean'],
            'writing_guide' => ['nullable', 'string', 'max:'.Workspace::WRITING_GUIDE_MAX_LENGTH],
        ];
    }
}
