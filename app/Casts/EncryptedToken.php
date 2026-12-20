<?php

declare(strict_types=1);

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * An encrypted OAuth token, like Laravel's `encrypted` cast, except that an
 * empty stored value reads as an empty token instead of throwing.
 *
 * A database loaded from the secret-stripped dump (`database/dumps/firstpost.sql`)
 * holds `''` in the NOT NULL `access_token` column. The `encrypted` cast tries
 * to decrypt that `''`, both on read and when Eloquent compares the old value
 * during a save, so reconnecting the channel failed with "The payload is invalid"
 * and the account could never get a new token.
 *
 * @implements CastsAttributes<string|null, string|null>
 */
class EncryptedToken implements CastsAttributes
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value === '') {
            return '';
        }

        return Crypt::decryptString((string) $value);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        return Crypt::encryptString((string) $value);
    }
}
