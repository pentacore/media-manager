<?php

declare(strict_types=1);

use App\Actions\CreateUserWithBootstrapRole;
use App\Enums\UserRole;
use App\Models\EmbyUserLink;
use App\Models\ServiceConnection;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Mockery\MockInterface;
use PragmaRX\Google2FA\Google2FA;

beforeEach(function (): void {
    Http::preventStrayRequests();

    $this->embyConnection = ServiceConnection::factory()->emby()->create([
        'url' => 'http://emby.local:8096',
        'api_key' => 'emby-api-key',
    ]);
});

test('emby login succeeds with valid credentials', function (): void {
    Notification::fake();
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => [
                'Id' => 'emby-user-123',
                'Name' => 'EmbyUser',
            ],
            'AccessToken' => 'some-token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'EmbyUser',
        'password' => 'embypass',
        'email' => 'emby@example.com',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $user = User::where('email', 'emby@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->name)->toBe('EmbyUser');
    expect($user->role)->toBe(UserRole::Admin); // first user
    // Emby does not vouch for the typed address, so its owner has to confirm it.
    expect($user->email_verified_at)->toBeNull();
    Notification::assertSentTo($user, VerifyEmail::class);
    $this->get(route('dashboard'))->assertRedirect(route('verification.notice'));

    expect(EmbyUserLink::where('user_id', $user->id)->where('emby_user_id', 'emby-user-123')->exists())->toBeTrue();
});

test('emby login with existing link skips email requirement', function (): void {
    $user = User::factory()->create();
    EmbyUserLink::factory()->create([
        'user_id' => $user->id,
        'emby_user_id' => 'emby-user-456',
        'emby_username' => 'ReturningUser',
    ]);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => [
                'Id' => 'emby-user-456',
                'Name' => 'ReturningUser',
            ],
            'AccessToken' => 'some-token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'ReturningUser',
        'password' => 'pass',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
    expect(User::count())->toBe(1);
});

test('emby login fails with invalid credentials', function (): void {
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([], 401),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'BadUser',
        'password' => 'wrongpass',
        'email' => 'bad@example.com',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('username');
});

test('emby login is rate limited', function (): void {
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([], 401),
    ]);

    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post(route('auth.emby'), [
            'username' => 'RateLimitedUser',
            'password' => 'wrongpass',
            'email' => 'rate-limited@example.com',
        ])->assertRedirect(route('login'));
    }

    $this->post(route('auth.emby'), [
        'username' => 'RateLimitedUser',
        'password' => 'wrongpass',
        'email' => 'rate-limited@example.com',
    ])->assertStatus(429);
});

test('emby login handles connection failures', function (): void {
    Http::fake(fn (): never => throw new ConnectionException('connection refused'));

    $this->post(route('auth.emby'), [
        'username' => 'UnavailableUser',
        'password' => 'embypass',
        'email' => 'unavailable@example.com',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('username');

    $this->assertGuest();
});

test('emby login fails when no active emby connection exists', function (): void {
    $this->embyConnection->update(['is_active' => false]);

    $this->post(route('auth.emby'), [
        'username' => 'User',
        'password' => 'pass',
        'email' => 'user@example.com',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('username');
});

test('emby login authenticates against the lowest-id active connection even when a later one was updated most recently', function (): void {
    $second = ServiceConnection::factory()->emby()->create([
        'url' => 'http://emby2.local:8096',
        'api_key' => 'emby2-api-key',
    ]);

    // Simulate a health ping touching connection #1 after #2 was created —
    // an unordered lookup could then return #2 first; findActive() must
    // still pick #1 by id regardless.
    $this->travel(1)->minute();
    $this->embyConnection->touch();

    expect($this->embyConnection->id)->toBeLessThan($second->id);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-user-first-server', 'Name' => 'FirstServerUser'],
            'AccessToken' => 'some-token',
        ]),
        'emby2.local:8096/*' => Http::response([], 500),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'FirstServerUser',
        'password' => 'embypass',
        'email' => 'first-server@example.com',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'emby.local:8096/Users/AuthenticateByName'));
});

test('emby first login requires email for new users', function (): void {
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-new', 'Name' => 'NewUser'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'NewUser',
        'password' => 'pass',
        // no email
    ])->assertSessionHasErrors('email');
});

test('emby second user gets viewer role', function (): void {
    User::factory()->admin()->create();

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-second', 'Name' => 'Second'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'Second',
        'password' => 'pass',
        'email' => 'second@example.com',
    ]);

    $user = User::where('email', 'second@example.com')->first();
    expect($user->role)->toBe(UserRole::Viewer);
});

test('emby login does not auto-link to existing local user by email match', function (): void {
    $victim = User::factory()->create([
        'email' => 'victim@example.com',
        'role' => UserRole::Admin,
    ]);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'attacker-emby-id', 'Name' => 'Attacker'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'Attacker',
        'password' => 'pass',
        'email' => 'victim@example.com',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    expect(EmbyUserLink::where('emby_user_id', 'attacker-emby-id')->exists())->toBeFalse();
    expect(EmbyUserLink::where('user_id', $victim->id)->exists())->toBeFalse();
    expect(User::count())->toBe(1);
});

test('emby login with linked account logs in regardless of email field', function (): void {
    $user = User::factory()->create(['email' => 'stored@example.com']);
    EmbyUserLink::factory()->create([
        'user_id' => $user->id,
        'emby_user_id' => 'emby-linked-7',
        'emby_username' => 'LinkedUser',
    ]);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-linked-7', 'Name' => 'LinkedUser'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'LinkedUser',
        'password' => 'pass',
        // Even if an attacker spoofs some arbitrary email, the already-linked account wins.
        'email' => 'different@example.com',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    expect(User::count())->toBe(1);
    expect(EmbyUserLink::count())->toBe(1);
});

test('emby login redirects a 2FA user to the challenge without authenticating', function (): void {
    $google2fa = resolve(Google2FA::class);
    $secret = $google2fa->generateSecretKey();

    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt($secret),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    EmbyUserLink::factory()->create([
        'user_id' => $user->id,
        'emby_user_id' => 'emby-2fa-user',
        'emby_username' => 'TwoFactorUser',
    ]);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-2fa-user', 'Name' => 'TwoFactorUser'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'TwoFactorUser',
        'password' => 'pass',
    ])->assertRedirect(route('two-factor.login'));

    $this->assertGuest();
    expect(session('login.id'))->toBe($user->id);
});

test('completing the challenge after emby login authenticates the user', function (): void {
    $google2fa = resolve(Google2FA::class);
    $secret = $google2fa->generateSecretKey();

    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt($secret),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    EmbyUserLink::factory()->create([
        'user_id' => $user->id,
        'emby_user_id' => 'emby-2fa-user-2',
        'emby_username' => 'ChallengedUser',
    ]);

    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-2fa-user-2', 'Name' => 'ChallengedUser'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->post(route('auth.emby'), [
        'username' => 'ChallengedUser',
        'password' => 'pass',
    ])->assertRedirect(route('two-factor.login'));

    $this->assertGuest();

    $this->post(route('two-factor.login.store'), [
        'code' => $google2fa->getCurrentOtp($secret),
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('first-time emby login creates the user through the bootstrap-role action', function (): void {
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response([
            'User' => ['Id' => 'emby-user-900', 'Name' => 'Racer'],
            'AccessToken' => 'token',
        ]),
    ]);

    $this->mock(CreateUserWithBootstrapRole::class, function (MockInterface $mock): void {
        $mock->shouldReceive('execute')
            ->once()
            ->with(['name' => 'Racer', 'email' => 'racer@example.com'])
            ->andReturnUsing(fn (array $attributes): User => User::factory()->unverified()->create($attributes));
    });

    $this->post(route('auth.emby'), [
        'username' => 'Racer',
        'password' => 'pw',
        'email' => 'racer@example.com',
    ])->assertRedirect(route('dashboard'));

    $user = User::query()->where('email', 'racer@example.com')->sole();
    expect($user->email_verified_at)->toBeNull()
        ->and(EmbyUserLink::query()->where('user_id', $user->id)->where('emby_user_id', 'emby-user-900')->exists())->toBeTrue();
});

test('a first emby login still signs in when the verification email cannot be sent', function (): void {
    Http::fake([
        'emby.local:8096/Users/AuthenticateByName' => Http::response(['User' => ['Id' => 'emby-no-mail', 'Name' => 'NoMail'], 'AccessToken' => 'token']),
    ]);
    Notification::shouldReceive('send')->andThrow(new RuntimeException('mail is down'));

    $this->post(route('auth.emby'), ['username' => 'NoMail', 'password' => 'pw', 'email' => 'no-mail@example.com'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();
});
