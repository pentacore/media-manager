<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\User;
use Throwable;

/**
 * Sends the verification email to an account an outside login just created.
 * A mail failure must not fail the sign-in: the account exists by then, and
 * the "verify email" page the user lands on can send the message again.
 */
class SendVerificationEmail
{
    public function execute(User $user): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $throwable) {
            report($throwable);
        }
    }
}
