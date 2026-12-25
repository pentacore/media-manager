<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\EmbyUserLink;
use App\Models\PushSubscription;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Removes every way into an account, and every place its notifications go,
 * that was set up before its email address was confirmed. Whoever set those
 * up may not be the person who owns the address.
 */
class RevokeUserAccess
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function execute(User $user): void
    {
        DB::transaction(function () use ($user): void {
            // One at a time, so the model observers run.
            $user->embyUserLinks()->get()->each(static fn (EmbyUserLink $embyUserLink): ?bool => $embyUserLink->delete());
            $user->pushSubscriptions()->get()->each(static fn (PushSubscription $pushSubscription): ?bool => $pushSubscription->delete());

            $user->forceFill([
                'password' => null,
                // An unused invite, or one opened but not finished, could still set a password.
                'invite_accepted_at' => $user->invite_accepted_at ?? now(),
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'ntfy_topic' => null,
                'discord_webhook_url' => null,
                'telegram_chat_id' => null,
                'webhook_url' => null,
                'webhook_secret' => null,
                'remember_token' => Str::random(60),
                'session_version' => $user->session_version + 1,
            ])->save();

            $this->auditLogger->record(
                'user.access_revoked',
                $user,
                sprintf('Removed the earlier sign-in methods of %s.', $user->name),
            );
        });
    }
}
