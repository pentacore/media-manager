<?php

declare(strict_types=1);

use App\Models\User;

test('profile page is displayed', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('profile.edit'));

    $response->assertOk();
});

test('the settings index redirects to the profile page', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/settings')
        ->assertRedirect(route('profile.edit'));
});

test('profile information can be updated', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'current_password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
    expect($user->email_verified_at)->toBeNull();
});

test('email verification status is unchanged when the email address is unchanged', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.edit'));

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('user can delete their account', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect($user->fresh())->toBeNull();
});

test('correct password must be provided to delete account', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrors('password')
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh())->not->toBeNull();
});

test('the only admin cannot delete their account', function (): void {
    $admin = User::factory()->admin()->create();
    User::factory()->member()->create();

    $this->actingAs($admin)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertSessionHasErrors('password')
        ->assertRedirect(route('profile.edit'));

    $this->assertAuthenticatedAs($admin);
    expect($admin->fresh())->not->toBeNull();
});

test('an admin can delete their account while another admin remains', function (): void {
    $admin = User::factory()->admin()->create();
    User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect($admin->fresh())->toBeNull();
});

test('changing the email needs the current password', function (array $password): void {
    $user = User::factory()->create(['email' => 'owner@example.com']);

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => 'Test User', 'email' => 'other@example.com', ...$password])
        ->assertSessionHasErrors('current_password');

    expect($user->refresh()->email)->toBe('owner@example.com')
        ->and($user->hasVerifiedEmail())->toBeTrue();
})->with([
    'missing' => [[]],
    'wrong' => [['current_password' => 'not-the-password']],
]);

test('an account without a password cannot change its email', function (): void {
    $user = User::factory()->create(['email' => 'owner@example.com', 'password' => null]);

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => 'Test User', 'email' => 'other@example.com', 'current_password' => 'anything'])
        ->assertSessionHasErrors('current_password');

    expect($user->refresh()->email)->toBe('owner@example.com');
});

test('the same email in other capitals needs no password', function (): void {
    $user = User::factory()->create(['email' => 'owner@example.com']);

    $this->actingAs($user)
        ->patch(route('profile.update'), ['name' => 'Test User', 'email' => 'Owner@Example.com'])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->name)->toBe('Test User')
        ->and($user->hasVerifiedEmail())->toBeTrue();
});
