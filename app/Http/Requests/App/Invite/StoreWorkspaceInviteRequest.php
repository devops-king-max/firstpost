<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Invite;

use App\Http\Requests\App\Invite\Concerns\ValidatesMemberAccess;
use App\Models\Workspace;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreWorkspaceInviteRequest extends FormRequest
{
    use ValidatesMemberAccess;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'workspace_ids' => ['sometimes', 'array', 'min:1'],
            'workspace_ids.*' => ['uuid'],
            ...$this->memberAccessRules(),
        ];
    }

    /**
     * The account workspaces this invite covers: the picked ones the inviter
     * may add people to, else the workspace the invite is sent from. A pick
     * from another account or one the inviter does not administer is dropped
     * rather than trusted.
     *
     * @return list<string>
     */
    public function invitableWorkspaceIds(Workspace $fallback): array
    {
        $picked = collect($this->input('workspace_ids', []))
            ->filter(fn (mixed $id): bool => is_string($id))
            ->unique()
            ->values();

        if ($picked->isEmpty()) {
            return [$fallback->id];
        }

        $ids = Workspace::query()
            ->whereIn('id', $picked->all())
            ->where('account_id', $fallback->account_id)
            ->get()
            ->filter(fn (Workspace $workspace): bool => (bool) $this->user()?->can('inviteMember', $workspace))
            ->pluck('id')
            ->values()
            ->all();

        return $ids === [] ? [$fallback->id] : $ids;
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => __('validation.required', ['attribute' => 'email']),
            'email.email' => __('validation.email', ['attribute' => 'email']),
            'email.max' => __('validation.max.string', ['attribute' => 'email', 'max' => 255]),
            'workspace_ids.array' => __('validation.array', ['attribute' => 'workspaces']),
            'workspace_ids.min' => __('validation.min.array', ['attribute' => 'workspaces', 'min' => 1]),
            'workspace_ids.*.uuid' => __('validation.uuid', ['attribute' => 'workspace']),
        ];
    }
}
