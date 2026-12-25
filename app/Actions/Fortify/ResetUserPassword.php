<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Actions\RevokeUserAccess;
use App\Concerns\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    public function __construct(private readonly RevokeUserAccess $revokeUserAccess) {}

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  array<string, string>  $input
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        DB::transaction(function () use ($user, $input): void {
            // The reset link proves who owns the address. Nobody had shown
            // that before, so whoever created the account loses access.
            if (! $user->hasVerifiedEmail()) {
                $this->revokeUserAccess->execute($user, keepTwoFactor: true);
                $user->markEmailAsVerified();
            }

            $user->forceFill([
                'password' => $input['password'],
                // Signs out every session; Fortify replaces the remember token.
                'session_version' => $user->session_version + 1,
            ])->save();
        });
    }
}
