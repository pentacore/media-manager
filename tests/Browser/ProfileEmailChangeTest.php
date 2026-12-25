<?php

declare(strict_types=1);

use App\Models\User;

test('changing the email on the profile page asks for the current password', function (): void {
    $user = User::factory()->member()->create(['name' => 'Rachel Demo', 'email' => 'rachel@example.com']);
    $this->actingAs($user);

    $webpage = visit(route('profile.edit', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());

    $webpage->assertMissing('#current-password')
        ->fill('#email', 'Rachel@Example.com')
        ->assertMissing('#current-password')
        ->fill('#email', 'new@example.com')
        ->assertVisible('#current-password')
        ->fill('#current-password', 'not-the-password')
        ->click('[data-test="update-profile-button"]')
        ->assertSee('The password is incorrect.');

    $webpage->fill('#current-password', 'password')
        ->click('[data-test="update-profile-button"]')
        ->assertSee('Email address is unverified.')
        ->assertMissing('#current-password');

    expect($user->refresh()->email)->toBe('new@example.com');
});

test('an account without a password is sent to set one before changing the email', function (): void {
    $this->actingAs(User::factory()->member()->create(['password' => null]));

    $webpage = visit(route('profile.edit', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());

    $webpage->fill('#email', 'new@example.com')
        ->assertMissing('#current-password')
        ->assertDisabled('[data-test="update-profile-button"]')
        ->click('Set one first.')
        ->assertPathIs(route('auth.set-password', absolute: false));
});
