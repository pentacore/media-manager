<?php

declare(strict_types=1);

namespace App\Listeners\Auth;

use App\Http\Middleware\EndRevokedSessions;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Session;

/**
 * Ties a new session to the user's current session version, which
 * EndRevokedSessions compares on every request.
 */
class StoreSessionVersion
{
    public function handle(Login $login): void
    {
        if ($login->user instanceof User) {
            Session::put(EndRevokedSessions::SESSION_KEY, (int) $login->user->session_version);
        }
    }
}
