<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Http\Requests\Concerns\LowercasesEmail;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ConditionalRules;
use Illuminate\Validation\Rule;
use Override;

class ProfileUpdateRequest extends FormRequest
{
    use LowercasesEmail;
    use PasswordValidationRules;
    use ProfileValidationRules;

    /**
     * Get the validation rules that apply to the request. A new email address
     * needs the current password: whoever controls the address can reset the
     * password or sign in through SSO, so an open session must not be enough.
     *
     * @return array<string, ConditionalRules|ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->profileRules($this->user()?->id),
            'current_password' => Rule::when($this->input('email') !== $this->user()?->email, $this->currentPasswordRules()),
        ];
    }

    /**
     * @return array<string, string>
     */
    #[Override]
    public function messages(): array
    {
        return [
            'current_password.required' => 'Enter your current password to change your email address.',
        ];
    }
}
