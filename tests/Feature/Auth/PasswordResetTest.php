<?php

declare(strict_types=1);

use App\Actions\FindOrCreateSsoUser;
use App\Exceptions\SsoEmailCollisionException;
use App\Models\EmbyUserLink;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Fortify\Features;

beforeEach(function (): void {
    $this->skipUnlessFortifyHas(Features::resetPasswords());
});

test('reset password link screen can be rendered', function (): void {
    $response = $this->get(route('password.request'));

    $response->assertOk();
});

test('reset password link can be requested', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification): true {
        $response = $this->get(route('password.reset', $notification->token));

        $response->assertOk();

        return true;
    });
});

test('password can be reset with valid token', function (): void {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user): true {
        $response = $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        return true;
    });
});

test('password cannot be reset with invalid token', function (): void {
    $user = User::factory()->create();

    $response = $this->post(route('password.update'), [
        'token' => 'invalid-token',
        'email' => $user->email,
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ]);

    $response->assertSessionHasErrors('email');
});

test('resetting the password of an unverified account removes the access set up before', function (): void {
    $user = User::factory()->unverified()->create();
    EmbyUserLink::factory()->create(['user_id' => $user->id]);

    $this->post(route('password.update'), [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'New-Passw0rd!x',
        'password_confirmation' => 'New-Passw0rd!x',
    ])->assertRedirect(route('login'));

    $user->refresh();
    expect($user->hasVerifiedEmail())->toBeTrue()
        ->and(Hash::check('New-Passw0rd!x', (string) $user->password))->toBeTrue()
        ->and($user->embyUserLinks()->exists())->toBeFalse()
        ->and($user->session_version)->toBeGreaterThan(0);

    // A session from before the reset has version 0.
    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));
    Auth::forgetGuards();

    // The owner signs in with the new password and gets in.
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'New-Passw0rd!x'])->assertRedirect(route('dashboard'));
    $this->get(route('dashboard'))->assertOk();
});

test('resetting the password of a verified account keeps its Emby link and signs out every session', function (): void {
    $user = User::factory()->create();
    EmbyUserLink::factory()->create(['user_id' => $user->id]);
    $rememberToken = $user->remember_token;

    $this->post(route('password.update'), [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'New-Passw0rd!x',
        'password_confirmation' => 'New-Passw0rd!x',
    ])->assertRedirect(route('login'));

    expect($user->refresh()->embyUserLinks()->exists())->toBeTrue()
        ->and($user->remember_token)->not->toBe($rememberToken);

    // A session from before the reset has version 0.
    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('resetting the password of an unverified account ends its Authentik link but keeps 2FA', function (): void {
    $user = User::factory()->unverified()->create(['sso_provider' => 'authentik', 'sso_id' => 'auth-earlier']);
    $user->forceFill(['two_factor_secret' => encrypt('secret'), 'two_factor_confirmed_at' => now()])->save();

    $this->post(route('password.update'), [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'New-Passw0rd!x',
        'password_confirmation' => 'New-Passw0rd!x',
    ])->assertRedirect(route('login'));

    $user->refresh();
    expect($user->sso_id)->toBeNull()
        ->and($user->sso_provider)->toBeNull()
        ->and($user->two_factor_confirmed_at)->not->toBeNull();

    // The earlier identity, whose address Authentik does not vouch for, no longer opens the account.
    expect(fn () => resolve(FindOrCreateSsoUser::class)->execute('authentik', 'auth-earlier', $user->email, 'Earlier'))
        ->toThrow(SsoEmailCollisionException::class);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'New-Passw0rd!x'])
        ->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});
