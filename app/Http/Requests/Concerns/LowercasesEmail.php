<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Lowercases a form request's `email` before it is validated, the way User
 * stores it, so the unique rule compares like for like.
 *
 * @phpstan-require-extends FormRequest
 */
trait LowercasesEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => User::normalizeEmail($this->input('email'))]);
        }
    }
}
