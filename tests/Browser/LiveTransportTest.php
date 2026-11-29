<?php

declare(strict_types=1);

use App\Models\MediaReplacementAttempt;
use App\Models\ServiceConnection;
use App\Models\User;
use Illuminate\Support\Facades\Http;

/*
 * The client side of live props (resources/js/lib/liveTransport.ts) and the
 * reconnect signal in resources/js/composables/useWebSocket.ts. There is no
 * Reverb broker in the test env, so the pusher-js connection state is driven
 * by emitting `state_change` on it, and broadcasts by echoEmitScript().
 */

/**
 * Emits a pusher-js connection state change, as a dropped or restored Reverb
 * connection would.
 */
function liveTransportStateChangeScript(string $previous, string $current): string
{
    return sprintf(
        "window.Pusher.instances[0].connection.emit('state_change', { previous: '%s', current: '%s' })",
        $previous,
        $current,
    );
}

function liveTransportAttemptListenersScript(): string
{
    return "(window.Pusher?.instances?.[0]?.channel('private-admin.media-replacement')?.callbacks?.get('MediaReplacementAttemptChanged') ?? []).length";
}

test('the first connect does not count as a reconnect', function (): void {
    $attempt = MediaReplacementAttempt::factory()->verified()->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('admin.media-replacement.attempts.index', absolute: false))
        ->assertNoSmoke()
        ->assertCount(sprintf('[data-attempt-row="%d"]', $attempt->id), 1);
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(liveTransportStateChangeScript('connecting', 'connected'));
    $webpage->wait(1.5);

    expect($webpage->script('window.__mmReloads.length'))->toBe(0);

    // The recorder is wired: a broadcast for the page does reload it.
    $webpage->script(echoEmitScript('admin.media-replacement', 'MediaReplacementAttemptChanged', [
        'id' => $attempt->id, 'status' => 'verified',
    ]));
    $webpage->script(confirmDialogWaitUntilScript('window.__mmReloads.length > 0'));

    expect($webpage->script('window.__mmReloads'))->toContain('attempts,statusCounts');
    $webpage->assertNoSmoke();
});

test('leaving a live page keeps the nav badge listener on the shared channel', function (): void {
    MediaReplacementAttempt::factory()->verified()->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('admin.media-replacement.attempts.index', absolute: false))
        ->assertNoSmoke()
        ->assertCount('[data-attempt-row]', 1);
    $webpage->script(appHydratedScript());
    // The page and the nav badge both listen on the shared channel.
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s >= 2', liveTransportAttemptListenersScript())));

    $before = $webpage->script(liveTransportAttemptListenersScript());

    $webpage->click('[data-nav-item="Dashboard"]')
        ->assertPathIs(route('dashboard', absolute: false));
    // The page's own listener goes with it.
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s < %d', liveTransportAttemptListenersScript(), $before)));
    $after = $webpage->script(liveTransportAttemptListenersScript());

    expect($before)->toBeGreaterThanOrEqual(2)
        ->and($after)->toBeGreaterThanOrEqual(1)
        ->and($after)->toBeLessThan($before);
    $webpage->assertNoSmoke();
});

test('a restored connection reloads the live props once', function (): void {
    $attempt = MediaReplacementAttempt::factory()->verified()->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('admin.media-replacement.attempts.index', absolute: false))
        ->assertNoSmoke()
        ->assertCount(sprintf('[data-attempt-row="%d"]', $attempt->id), 1);
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // Connected first, as on page load: that is not a reconnect (the test above).
    $webpage->script(liveTransportStateChangeScript('connecting', 'connected'));
    $webpage->wait(1);

    expect($webpage->script('window.__mmReloads.length'))->toBe(0);

    $webpage->script(liveTransportStateChangeScript('connected', 'unavailable'));
    $webpage->script(liveTransportStateChangeScript('unavailable', 'connected'));
    $webpage->script(confirmDialogWaitUntilScript('window.__mmReloads.length > 0'));
    $webpage->wait(1.5);

    // The sidebar's nav badges catch up with a reload of their own.
    $reloads = array_values(array_filter(
        $webpage->script('window.__mmReloads'),
        fn (string $only): bool => $only !== 'nav',
    ));
    expect($reloads)->toHaveCount(1)
        ->and(explode(',', (string) $reloads[0]))->toContain('attempts', 'statusCounts');
    $webpage->assertNoSmoke();
});

/**
 * @return array<string, mixed>
 */
function nowPlayingExampleSession(): array
{
    return [
        'Id' => 'example-session-1',
        'UserName' => 'Example User',
        'Client' => 'Example Client',
        'DeviceName' => 'Example Device',
        'NowPlayingItem' => ['Id' => 'item-1', 'Name' => 'Example Movie', 'Type' => 'Movie', 'RunTimeTicks' => 18_000_000_000],
        'PlayState' => ['PositionTicks' => 6_000_000_000, 'IsPaused' => false],
    ];
}

test('now playing shows the empty state after a reconnect with no sessions', function (): void {
    ServiceConnection::factory()->emby()->create(['url' => 'http://emby.example.test']);
    $sessions = [nowPlayingExampleSession()];
    fakeServiceHttp(function () use (&$sessions) {
        return Http::response($sessions);
    });
    $this->actingAs(User::factory()->create());

    $webpage = visit(route('monitoring.now-playing', absolute: false))
        ->assertNoSmoke()
        ->assertSee('Example Movie');
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // Stopped while the connection was down.
    $sessions = [];

    $webpage->script(liveTransportStateChangeScript('connecting', 'connected'));
    $webpage->script(liveTransportStateChangeScript('connected', 'unavailable'));
    $webpage->script(liveTransportStateChangeScript('unavailable', 'connected'));
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-session-card]') === null"));

    $webpage->assertSee('No active playback sessions')
        ->assertDontSee('Example Movie')
        ->assertNoSmoke();
});

test('now playing reloads its sessions when playback is broadcast', function (): void {
    ServiceConnection::factory()->emby()->create(['url' => 'http://emby.example.test']);
    $sessions = [];
    fakeServiceHttp(function () use (&$sessions) {
        return Http::response($sessions);
    });
    $this->actingAs(User::factory()->create());

    $webpage = visit(route('monitoring.now-playing', absolute: false))
        ->assertNoSmoke()
        ->assertSee('No active playback sessions');
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $sessions = [nowPlayingExampleSession()];

    $webpage->script(echoEmitScript('emby.activity', 'EmbyPlaybackUpdated', [
        'id' => 1,
        'emby_user_link_id' => 1,
        'user_id' => null,
        'media_type' => 'Movie',
        'media_title' => 'Example Movie',
        'series_title' => null,
        'action' => 'started',
        'play_position' => 0,
        'duration_ticks' => 18_000_000_000,
        'emby_username' => 'Example User',
        'created_at' => '2026-10-12T10:00:00.000000Z',
        'updated_at' => '2026-10-12T10:00:00.000000Z',
    ], 2));
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-session-card]') !== null"));

    expect(array_values(array_filter($webpage->script('window.__mmReloads'), fn (string $only): bool => in_array('sessions', explode(',', $only), true))))->not->toBeEmpty();
    $webpage->assertSee('Example Movie')
        ->assertNoSmoke();
});

test('the attempt detail page reloads on its own attempt channel', function (): void {
    $attempt = MediaReplacementAttempt::factory()->verified()->create();
    $other = MediaReplacementAttempt::factory()->verified()->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('admin.media-replacement.attempts.show', $attempt, absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $channels = $webpage->script(echoSubscribedChannelsScript('admin.media-replacement.'.$attempt->id, 'MediaReplacementAttemptChanged'));
    expect($channels)->toContain('private-admin.media-replacement.'.$attempt->id)
        ->not->toContain('private-admin.media-replacement.'.$other->id);

    // Another attempt's channel is not this page's (no-op emit, no listeners).
    $webpage->script(echoEmitScript('admin.media-replacement.'.$other->id, 'MediaReplacementAttemptChanged', ['id' => $other->id, 'status' => 'verified'], 0));
    $webpage->wait(2);

    expect($webpage->script('window.__mmReloads'))->toBe([]);

    $webpage->script(echoEmitScript('admin.media-replacement.'.$attempt->id, 'MediaReplacementAttemptChanged', ['id' => $attempt->id, 'status' => 'verified']));
    $webpage->script(confirmDialogWaitUntilScript('window.__mmReloads.length > 0'));
    $webpage->wait(1.5);

    expect($webpage->script('window.__mmReloads'))->toBe(['attempt']);
    $webpage->assertNoSmoke();
});
