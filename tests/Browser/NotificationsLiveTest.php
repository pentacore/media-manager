<?php

declare(strict_types=1);

use App\Models\User;

test('the notifications page reloads when a notification row is stored', function (): void {
    $user = User::factory()->create();
    $this->actingAs($user);

    $webpage = visit(route('notifications.index', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(echoEmitScript('App.Models.User.'.$user->id, 'UserNotificationStored', ['id' => 'abc']));
    $webpage->script(confirmDialogWaitUntilScript('window.__mmReloads.length > 0'));
    $webpage->wait(1.5);

    $reloads = $webpage->script('window.__mmReloads');
    expect($reloads)->toHaveCount(1)
        ->and(explode(',', (string) $reloads[0]))->toContain('notifications', 'unreadCount');
    $webpage->assertNoSmoke();
});

test('the toast listener keeps working on the notifications page', function (): void {
    $user = User::factory()->admin()->create();
    $this->actingAs($user);

    $webpage = visit(route('notifications.index', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // The layout's toast listener and the nav badge both listen for the event
    // on the shared channel, so wait for both before emitting.
    $webpage->script(echoEmitScript('members.actions', 'ActionRequestCreated', [
        'id' => 1, 'type' => 'Example type', 'source_service' => 'Example source', 'target_service' => 'Example target',
    ], 2));
    $webpage->assertSee('New Action Request')
        ->assertSee('Example type from Example source');

    // The page's own live prop still reloads alongside the toast.
    $webpage->script(echoEmitScript('App.Models.User.'.$user->id, 'UserNotificationStored', ['id' => 'abc']));
    $webpage->script(confirmDialogWaitUntilScript("window.__mmReloads.some((only) => only.split(',').includes('notifications'))"));
    $webpage->wait(1.5);

    $reloads = array_values(array_filter(
        $webpage->script('window.__mmReloads'),
        fn (string $only): bool => in_array('notifications', explode(',', $only), true),
    ));
    expect($reloads)->toHaveCount(1)
        ->and(explode(',', $reloads[0]))->toContain('notifications', 'unreadCount');
    $webpage->assertNoSmoke();
});
