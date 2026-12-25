<?php

declare(strict_types=1);

use App\Actions\FindOrCreateSsoUser;
use App\Enums\UserRole;
use App\Models\EmbyUserLink;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

function mockSocialiteUser(string $id = 'auth-123', string $email = 'sso@example.com', string $name = 'SSO User', ?string $avatar = null, bool $emailVerified = true): void
{
    $socialiteUser = new SocialiteUser;
    $socialiteUser->id = $id;
    $socialiteUser->email = $email;
    $socialiteUser->name = $name;
    $socialiteUser->avatar = $avatar;
    $socialiteUser->user = ['email_verified' => $emailVerified];

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);
}

test('authentik redirect sends to provider', function (): void {
    Socialite::shouldReceive('driver->redirect')->once()->andReturn(redirect('https://authentik.example.com'));

    $this->get(route('auth.authentik'))
        ->assertRedirect();
});

test('authentik callback creates new user', function (): void {
    mockSocialiteUser();

    $this->get(route('auth.authentik.callback'))
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $user = User::where('email', 'sso@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->sso_provider)->toBe('authentik');
    expect($user->sso_id)->toBe('auth-123');
    expect($user->name)->toBe('SSO User');
    expect($user->role)->toBe(UserRole::Admin); // first user
    expect($user->email_verified_at)->not->toBeNull(); // SSO bypasses email verification
});

test('authentik callback assigns viewer to non-first user', function (): void {
    User::factory()->admin()->create();

    mockSocialiteUser(id: 'auth-456', email: 'second@example.com', name: 'Second');

    $this->get(route('auth.authentik.callback'));

    $user = User::where('email', 'second@example.com')->first();
    expect($user->role)->toBe(UserRole::Viewer);
});

test('authentik callback links existing user by email', function (): void {
    $existing = User::factory()->create(['email' => 'existing@example.com']);

    mockSocialiteUser(id: 'auth-link', email: 'existing@example.com', name: 'Linked');

    $this->get(route('auth.authentik.callback'));

    $this->assertAuthenticated();

    $existing->refresh();
    expect($existing->sso_provider)->toBe('authentik');
    expect($existing->sso_id)->toBe('auth-link');
});

test('authentik callback verifies email of linked unverified user', function (): void {
    $existing = User::factory()->unverified()->create(['email' => 'unverified@example.com']);
    expect($existing->email_verified_at)->toBeNull();

    mockSocialiteUser(id: 'auth-unverified', email: 'unverified@example.com', name: 'Linked');

    $this->get(route('auth.authentik.callback'));

    $this->assertAuthenticated();

    $existing->refresh();
    expect($existing->sso_provider)->toBe('authentik');
    expect($existing->email_verified_at)->not->toBeNull();
});

test('authentik callback refuses to link an existing account when the IdP email is unverified', function (): void {
    $existing = User::factory()->create(['email' => 'victim@example.com']);

    mockSocialiteUser(id: 'auth-takeover', email: 'victim@example.com', name: 'Attacker', emailVerified: false);

    $this->get(route('auth.authentik.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');

    $this->assertGuest();

    $existing->refresh();
    expect($existing->sso_provider)->toBeNull()
        ->and($existing->sso_id)->toBeNull();
});

test('authentik callback creates a new user without verified email when the claim is absent', function (): void {
    Notification::fake();
    mockSocialiteUser(id: 'auth-nv', email: 'newbie@example.com', name: 'Newbie', emailVerified: false);

    $this->get(route('auth.authentik.callback'))
        ->assertRedirect(route('dashboard'));

    $user = User::where('email', 'newbie@example.com')->first();
    expect($user)->not->toBeNull()
        ->and($user->email_verified_at)->toBeNull();
    Notification::assertSentTo($user, VerifyEmail::class);
});

test('authentik callback logs in returning SSO user', function (): void {
    User::factory()->create([
        'sso_provider' => 'authentik',
        'sso_id' => 'auth-returning',
        'email' => 'returning@example.com',
    ]);

    mockSocialiteUser(id: 'auth-returning', email: 'returning@example.com');

    $this->get(route('auth.authentik.callback'));

    $this->assertAuthenticated();
    expect(User::count())->toBe(1);
});

test('sso provider identities must be unique', function (): void {
    User::factory()->create([
        'sso_provider' => 'authentik',
        'sso_id' => 'duplicate-provider-id',
    ]);

    expect(fn () => User::factory()->create([
        'sso_provider' => 'authentik',
        'sso_id' => 'duplicate-provider-id',
    ]))->toThrow(QueryException::class);
});

test('authentik callback handles provider error gracefully', function (): void {
    Socialite::shouldReceive('driver->user')->andThrow(new Exception('Provider error'));

    $this->get(route('auth.authentik.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');
});

test('authentik callback without an email sends the user back with a reason', function (): void {
    mockSocialiteUser(email: '');

    $this->get(route('auth.authentik.callback'))
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Your Authentik account has no email address. Add one in Authentik and try again.');

    $this->assertGuest();
});

test('authentik callback names a user without a name after their email', function (): void {
    mockSocialiteUser(email: 'nameless@example.com', name: '');

    $this->get(route('auth.authentik.callback'))->assertRedirect(route('dashboard'));

    expect(User::query()->sole()->name)->toBe('nameless@example.com');
});

test('authentik callback finds an account whatever the case of its email', function (): void {
    $existing = User::factory()->create(['email' => 'existing@example.com']);
    mockSocialiteUser(email: 'Existing@Example.com');

    $this->get(route('auth.authentik.callback'))->assertRedirect(route('dashboard'));

    expect(User::query()->sole()->id)->toBe($existing->id);
});

test('authentik takes an unverified account over from whoever created it', function (): void {
    $user = User::factory()->unverified()->create([
        'email' => 'owner@example.com',
        'role' => UserRole::Member,
        'webhook_url' => 'https://hooks.example.com/creator',
    ]);
    EmbyUserLink::factory()->create(['user_id' => $user->id]);
    $user->forceFill(['two_factor_secret' => encrypt('secret'), 'two_factor_confirmed_at' => now()])->save();
    $rememberToken = $user->remember_token;

    mockSocialiteUser(id: 'auth-owner', email: 'owner@example.com', name: 'Owner');
    $this->get(route('auth.authentik.callback'))->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $user->refresh();
    expect($user->sso_id)->toBe('auth-owner')
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->role)->toBe(UserRole::Member)
        ->and($user->password)->toBeNull()
        ->and($user->two_factor_secret)->toBeNull()
        ->and($user->two_factor_confirmed_at)->toBeNull()
        ->and($user->webhook_url)->toBeNull()
        ->and($user->remember_token)->not->toBe($rememberToken)
        ->and($user->embyUserLinks()->exists())->toBeFalse();
    $this->assertDatabaseHas('activity_logs', ['action' => 'user.access_revoked']);

    // The owner's own new session goes on working.
    $this->get(route('auth.set-password'))->assertOk();
});

test('a session from before the takeover is signed out', function (): void {
    $user = User::factory()->unverified()->create(['email' => 'owner@example.com']);
    $this->post(route('login.store'), ['email' => 'owner@example.com', 'password' => 'password']);
    $this->assertAuthenticatedAs($user);

    // The owner signs in through Authentik from another browser.
    resolve(FindOrCreateSsoUser::class)->execute('authentik', 'auth-owner', 'owner@example.com', 'Owner', emailVerified: true);
    Auth::forgetGuards();

    $this->get(route('auth.set-password'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('authentik keeps the sign-in methods of a verified account it links', function (): void {
    $user = User::factory()->create(['email' => 'owner@example.com']);
    EmbyUserLink::factory()->create(['user_id' => $user->id]);

    mockSocialiteUser(id: 'auth-owner', email: 'owner@example.com', name: 'Owner');
    $this->get(route('auth.authentik.callback'))->assertRedirect(route('dashboard'));

    $user->refresh();
    expect($user->password)->not->toBeNull()
        ->and($user->session_version)->toBe(0)
        ->and($user->embyUserLinks()->exists())->toBeTrue();
});

test('an invite from before the takeover can no longer set a password', function (): void {
    $user = User::factory()->unverified()->create(['email' => 'owner@example.com', 'password' => null, 'invite_accepted_at' => null]);
    $inviteUrl = URL::temporarySignedRoute('auth.invite.accept', now()->addHours(48), ['user' => $user->id]);
    $this->get($inviteUrl)->assertRedirect(route('auth.set-password'));

    resolve(FindOrCreateSsoUser::class)->execute('authentik', 'auth-owner', 'owner@example.com', 'Owner', emailVerified: true);

    // The invite that was already open in this browser, then the link itself.
    $this->post(route('auth.set-password.store'), ['password' => 'New-Passw0rd!x', 'password_confirmation' => 'New-Passw0rd!x'])
        ->assertRedirect(route('login'));
    $this->get($inviteUrl)->assertRedirect(route('login'));

    $this->assertGuest();
    expect($user->refresh()->password)->toBeNull();
});
