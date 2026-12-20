<?php

declare(strict_types=1);

namespace App\Http\Requests\App\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class ChangeRequiredPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * The password the admin handed over must be replaced, not kept.
     *
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $current = (string) $this->user()?->password;

                if ($current !== '' && Hash::check((string) $this->input('password'), $current)) {
                    $validator->errors()->add('password', __('auth.change_password.same_as_temporary'));
                }
            },
        ];
    }
}
