<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\CreateUserWithBootstrapRole;
use App\Actions\SendVerificationEmail;
use App\Enums\ServiceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\EmbyLoginRequest;
use App\Models\EmbyUserLink;
use App\Models\ServiceConnection;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\TwoFactorAuthenticatable;

class EmbyAuthController extends Controller
{
    public function store(EmbyLoginRequest $embyLoginRequest, CreateUserWithBootstrapRole $createUserWithBootstrapRole, SendVerificationEmail $sendVerificationEmail): RedirectResponse
    {
        $connection = ServiceConnection::findActive(ServiceType::Emby);

        if (! $connection instanceof ServiceConnection) {
            return to_route('login')->withErrors(['username' => __('Emby authentication is not available.')]);
        }

        try {
            $response = Http::baseUrl($connection->url)
                ->withHeaders([
                    'X-Emby-Token' => $connection->api_key,
                ])
                ->timeout(10)
                ->connectTimeout(3)
                ->post('/Users/AuthenticateByName', [
                    'Username' => $embyLoginRequest->input('username'),
                    'Pw' => $embyLoginRequest->input('password'),
                ]);
        } catch (ConnectionException) {
            return to_route('login')->withErrors(['username' => __('Emby authentication is temporarily unavailable.')]);
        }

        if (! $response->successful()) {
            return to_route('login')->withErrors(['username' => __('Invalid Emby credentials.')]);
        }

        $embyUserId = $response->json('User.Id');
        $embyUsername = $response->json('User.Name');

        // Find existing linked user
        $link = EmbyUserLink::where('emby_user_id', $embyUserId)->first();

        if ($link) {
            $linkedUser = $link->user;

            if ($this->requiresTwoFactorChallenge($linkedUser)) {
                $embyLoginRequest->session()->put([
                    'login.id' => $linkedUser->getKey(),
                    'login.remember' => true,
                ]);

                event(new TwoFactorAuthenticationChallenged($linkedUser));

                return to_route('two-factor.login');
            }

            Auth::login($linkedUser, remember: true);

            return redirect()->intended(route('dashboard'));
        }

        // New Emby user — require email
        if (! $embyLoginRequest->filled('email')) {
            return back()->withErrors(['email' => __('Email is required for first-time Emby login.')]);
        }

        $email = $embyLoginRequest->input('email');

        // Reject when the email matches an existing local account that isn't Emby-linked.
        // Auto-linking by email match would allow an attacker with any Emby account to
        // hijack a local account by submitting the victim's email address.
        if (User::where('email', $email)->exists()) {
            return back()->withErrors([
                'email' => __('This email is already registered. Sign in with your original method first, then link your Emby account in Settings.'),
            ]);
        }

        // Create the user + link atomically. CreateUserWithBootstrapRole
        // takes the bootstrap advisory lock, so the first-user-becomes-admin
        // check is serialized with Fortify/SSO sign-ups; nested here it is a
        // savepoint and the lock is held until this outer commit. The unique
        // constraint on emby_user_id stays the final authority against races.
        try {
            $user = DB::transaction(function () use ($createUserWithBootstrapRole, $email, $embyUsername, $embyUserId): User {
                $user = $createUserWithBootstrapRole->execute([
                    'name' => $embyUsername,
                    'email' => $email,
                ]);

                EmbyUserLink::create([
                    'user_id' => $user->id,
                    'emby_user_id' => $embyUserId,
                    'emby_username' => $embyUsername,
                ]);

                return $user;
            });
        } catch (QueryException) {
            return back()->withErrors([
                'username' => __('Unable to complete Emby sign-in. Please try again.'),
            ]);
        }

        // Emby vouches for the username, not for the address typed next to it,
        // so the account stays unverified until its owner follows the link.
        $sendVerificationEmail->execute($user);

        Auth::login($user, remember: true);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Determine whether the given user must complete Fortify's two-factor
     * challenge before being authenticated, mirroring the condition in
     * Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable::handle().
     */
    private function requiresTwoFactorChallenge(User $user): bool
    {
        if (! in_array(TwoFactorAuthenticatable::class, class_uses_recursive($user), true)) {
            return false;
        }

        if (Fortify::confirmsTwoFactorAuthentication()) {
            return $user->two_factor_secret !== null && $user->two_factor_confirmed_at !== null;
        }

        return $user->two_factor_secret !== null;
    }
}
