<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs out a session that started before the user's sessions were revoked
 * (`users.session_version` was raised). Works with every session driver;
 * Laravel's own AuthenticateSession compares password hashes, so it skips
 * accounts without a password. A session from before the column existed has
 * no version and counts as 0, the column's default.
 */
class EndRevokedSessions
{
    public const string SESSION_KEY = 'auth.session_version';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || (int) $request->session()->get(self::SESSION_KEY, 0) === (int) $user->session_version) {
            return $next($request);
        }

        // Not logout(): that would also replace the remember token of the
        // sessions that are still valid.
        Auth::logoutCurrentDevice();
        $request->session()->invalidate();

        throw new AuthenticationException(redirectTo: route('login'));
    }
}
