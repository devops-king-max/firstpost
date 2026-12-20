<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Invite;

use App\Http\Requests\App\Invite\Concerns\ValidatesMemberAccess;
use App\Models\Workspace;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreMemberAccountRequest extends FormRequest
{
    use ValidatesMemberAccess;

    /**
     * The controller authorizes against the current workspace.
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

        if (is_string($this->input('name'))) {
            $this->merge(['name' => trim($this->input('name'))]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'workspace_ids' => ['sometimes', 'array', 'min:1'],
            'workspace_ids.*' => ['uuid'],
            ...$this->memberAccessRules(),
        ];
    }

    /**
     * The account workspaces the new user joins: the picked ones the admin may
     * add people to, else the workspace the account is created from. A pick from
     * another account or one the admin does not administer is dropped.
     *
     * @return list<string>
     */
    public function memberWorkspaceIds(Workspace $fallback): array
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

        if ($ids === []) {
            return [$fallback->id];
        }

        return $ids;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('validation.required', ['attribute' => __('settings.members.create_account.name')]),
            'name.max' => __('validation.max.string', ['attribute' => __('settings.members.create_account.name'), 'max' => 255]),
            'email.required' => __('validation.required', ['attribute' => 'email']),
            'email.email' => __('validation.email', ['attribute' => 'email']),
            'email.max' => __('validation.max.string', ['attribute' => 'email', 'max' => 255]),
            'email.unique' => __('settings.members.create_account.email_taken'),
            'workspace_ids.array' => __('validation.array', ['attribute' => 'workspaces']),
            'workspace_ids.min' => __('validation.min.array', ['attribute' => 'workspaces', 'min' => 1]),
            'workspace_ids.*.uuid' => __('validation.uuid', ['attribute' => 'workspace']),
        ];
    }
}
