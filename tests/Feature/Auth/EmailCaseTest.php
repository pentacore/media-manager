<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('an invited address with capitals can sign in and cannot be invited twice', function (): void {
    $admin = User::factory()->admin()->create();
    $invite = static fn (string $email): array => [
        'name' => 'New User',
        'email' => $email,
        'role' => 'member',
        'set_password' => true,
        'password' => 'CorrectHorseBatteryStaple',
        'password_confirmation' => 'CorrectHorseBatteryStaple',
    ];

    $this->actingAs($admin)->post(route('admin.users.store'), $invite('New.User@Example.com'))->assertSessionHasNoErrors();
    $this->actingAs($admin)->post(route('admin.users.store'), $invite('new.user@example.com'))->assertSessionHasErrors('email');
    auth()->logout();

    $this->post(route('login.store'), ['email' => 'New.User@Example.com', 'password' => 'CorrectHorseBatteryStaple']);

    $this->assertAuthenticatedAs(User::query()->where('email', 'new.user@example.com')->sole());
});

test('the migration lowercases stored addresses except those that would collide', function (): void {
    $alone = User::factory()->create();
    $upper = User::factory()->create();
    $lower = User::factory()->create(['email' => 'twin@example.com']);
    DB::table('users')->where('id', $alone->id)->update(['email' => 'Alone@Example.com']);
    DB::table('users')->where('id', $upper->id)->update(['email' => 'Twin@Example.com']);

    (require database_path('migrations/2026_12_25_120000_lowercase_user_emails.php'))->up();

    expect($alone->fresh()->email)->toBe('alone@example.com')
        ->and($upper->fresh()->email)->toBe('Twin@Example.com')
        ->and($lower->fresh()->email)->toBe('twin@example.com');
});
