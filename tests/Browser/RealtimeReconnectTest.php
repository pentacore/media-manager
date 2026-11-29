<?php

declare(strict_types=1);

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Models\ActivityLog;
use App\Models\EmbyActivity;
use App\Models\ServiceConnection;
use App\Models\User;
use Illuminate\Support\Facades\Http;

/*
 * The pages that patch rows in place from broadcasts (not live props) re-read
 * their data once when a dropped Reverb connection comes back. There is no
 * Reverb broker in the test env, so the pusher-js connection state is driven
 * by emitting `state_change` on it, as in LiveTransportTest.
 */

/**
 * Connected (as on page load), then dropped and restored: one reconnect.
 */
function realtimeReconnectScript(): string
{
    return <<<'JS'
        (() => {
            const connection = window.Pusher.instances[0].connection;
            connection.emit('state_change', { previous: 'connecting', current: 'connected' });
            connection.emit('state_change', { previous: 'connected', current: 'unavailable' });
            connection.emit('state_change', { previous: 'unavailable', current: 'connected' });
        })()
    JS;
}

/**
 * The recorded partial reloads whose `only` names $prop.
 *
 * @param  array<int, string>  $reloads
 * @return array<int, string>
 */
function realtimeReconnectReloadsOf(array $reloads, string $prop): array
{
    return array_values(array_filter(
        $reloads,
        fn (string $only): bool => in_array($prop, explode(',', $only), true),
    ));
}

test('the action queue reloads its requests after a reconnect', function (): void {
    ActionRequest::factory()->create(['status' => ActionRequestStatus::Completed, 'title' => 'Example older request']);
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('actions.requests.index', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // Created while the connection was down: no broadcast reaches the page.
    $missed = ActionRequest::factory()->create(['status' => ActionRequestStatus::Pending, 'title' => 'Example missed request']);

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript(sprintf("document.querySelector('[data-action-row=\"%d\"]') !== null", $missed->id)));
    $webpage->wait(1.5);

    $reloads = $webpage->script('window.__mmReloads');
    $queueReloads = realtimeReconnectReloadsOf($reloads, 'requests');

    expect($queueReloads)->toHaveCount(1)
        ->and(explode(',', $queueReloads[0]))->toContain('requests', 'statusCounts');
    $webpage->assertSeeIn(sprintf('[data-action-row="%d"]', $missed->id), 'Example missed request')
        ->assertMissing('[data-action-stale]')
        ->assertNoSmoke();
});

test('the dashboard reloads its stats and activity after a reconnect', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('dashboard', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    ActivityLog::factory()->create(['description' => 'Example missed activity.']);

    // The first connect (as on page load) never reloads.
    $webpage->script("window.Pusher.instances[0].connection.emit('state_change', { previous: 'connecting', current: 'connected' })");
    $webpage->wait(0.5);

    expect($webpage->script('window.__mmReloads'))->toBe([]);

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-dashboard-activity-row]') !== null"));
    $webpage->wait(1.5);

    $reloads = $webpage->script('window.__mmReloads');

    expect(realtimeReconnectReloadsOf($reloads, 'stats'))->toBe(['stats'])
        ->and(realtimeReconnectReloadsOf($reloads, 'recentActivity'))->toBe(['recentActivity'])
        ->and(realtimeReconnectReloadsOf($reloads, 'nav'))->toBe(['nav']);
    $webpage->assertSeeIn('[data-dashboard-activity-row]', 'Example missed activity.')
        ->assertNoSmoke();
});

test('a paused watch history waits for resume before reloading after a reconnect', function (): void {
    EmbyActivity::factory()->count(26)->create();
    $this->actingAs(User::factory()->admin()->create());

    // A later page pauses the live list. (A filter change is a full visit
    // that remounts the page with fresh rows, so it never resumes this list.)
    $webpage = visit(route('monitoring.watch-history', ['page' => 2], absolute: false))
        ->assertNoSmoke()
        ->assertCount('[data-watch-row]', 1);
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(realtimeReconnectScript());
    $webpage->wait(1.5);

    expect(realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'activities'))->toBe([]);
    // The list cannot say what it missed, so it says so.
    $webpage->assertSeeIn('[data-watch-stale]', 'Connection restored');

    // Back to the first page (a preserveState visit) resumes the list, which
    // catches up once.
    $webpage->click('[data-watch-page="1"]');
    $webpage->script(confirmDialogWaitUntilScript("(window.__mmReloads ?? []).includes('activities')"));
    $webpage->wait(1.5);

    expect(realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'activities'))->toBe(['activities']);
    $webpage->assertCount('[data-watch-row]', 25)
        ->assertMissing('[data-watch-stale]')
        ->assertNoSmoke();
});

test('a paused watch history shows the count and the reconnect line together', function (): void {
    EmbyActivity::factory()->count(26)->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('monitoring.watch-history', ['page' => 2], absolute: false))
        ->assertNoSmoke()
        ->assertCount('[data-watch-row]', 1);
    $webpage->script(appHydratedScript());

    // Stored for real, so the Refresh below reads a changed page.
    $new = EmbyActivity::factory()->create();

    $webpage->script(realtimeReconnectScript());
    $webpage->script(echoEmitScript('emby.activity', 'EmbyPlaybackUpdated', [
        'id' => $new->id,
        'emby_user_link_id' => 1,
        'user_id' => null,
        'media_type' => 'Episode',
        'media_title' => 'Example Show',
        'series_title' => 'Example Series',
        'action' => 'stopped',
        'play_position' => 1_200_000_000,
        'duration_ticks' => 18_000_000_000,
        'emby_username' => 'Example User',
        'created_at' => '2026-10-12T10:00:00.000000Z',
        'updated_at' => '2026-10-12T10:00:00.000000Z',
    ], 2));
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-watch-stale]')?.innerText.includes('1 new')"));

    $webpage->assertSeeIn('[data-watch-stale]', '1 new entry arrived.')
        ->assertSeeIn('[data-watch-stale]', 'Connection restored')
        ->click('[data-watch-stale] button');
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-watch-stale]') === null"));

    $webpage->assertMissing('[data-watch-stale]')
        ->assertNoSmoke();
});

test('a filtered activity log shows the reconnect notice', function (): void {
    ActivityLog::factory()->create(['description' => 'Example activity.']);
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('activity-log', ['category' => 'activity'], absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-activity-reconnect]') !== null"));
    $webpage->wait(1.5);

    expect(realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'logs'))->toBe([]);
    $webpage->assertSeeIn('[data-activity-reconnect]', 'Connection restored')
        ->assertNoSmoke();
});

test('the nav counts reload after a reconnect', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('profile.edit', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // Requested while the connection was down: the badge never heard of it.
    ActionRequest::factory()->create(['status' => ActionRequestStatus::Pending]);

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-nav-badge=\"Action Queue\"]')?.innerText.trim() === '1'"));
    $webpage->wait(1.5);

    $reloads = $webpage->script('window.__mmReloads');

    expect($reloads)->toHaveCount(1)
        ->and(explode(',', (string) $reloads[0]))->toContain('nav');
    $webpage->assertSeeIn('[data-nav-badge="Action Queue"]', '1')
        ->assertNoSmoke();
});

test('the AI prices reload their rows and refresh state after a reconnect', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('admin.ai-prices.index', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript("(window.__mmReloads ?? []).some((only) => only.split(',').includes('prices'))"));
    $webpage->wait(1.5);

    $priceReloads = realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'prices');

    expect($priceReloads)->toHaveCount(1)
        ->and(explode(',', $priceReloads[0]))->toContain('prices', 'refresh_running');
    $webpage->assertNoSmoke();
});

/**
 * Holds the next partial reload whose `X-Inertia-Partial-Data` names $prop:
 * its response is queued (not delivered) until `window.__mmReleaseHeld()`, or
 * dropped as a network failure by `window.__mmFailHeld()`.
 */
function realtimeReconnectHoldScript(string $prop): string
{
    return sprintf(<<<'JS'
        (() => {
            window.__mmHeldQueue = [];
            window.__mmHeldFinished = false;
            document.addEventListener('inertia:finish', (event) => {
                if (event.detail.visit.only.includes(%s)) {
                    window.__mmHeldFinished = true;
                }
            });
            window.__mmReleaseHeld = () => window.__mmHeldQueue.splice(0).forEach((held) => held.release());
            window.__mmFailHeld = () => window.__mmHeldQueue.splice(0).forEach((held) => held.fail());
            const setRequestHeader = XMLHttpRequest.prototype.setRequestHeader;
            XMLHttpRequest.prototype.setRequestHeader = function (name, value) {
                if (String(name).toLowerCase() === 'x-inertia-partial-data') {
                    this.__mmPartialData = String(value).split(',');
                }
                return setRequestHeader.call(this, name, value);
            };
            const send = XMLHttpRequest.prototype.send;
            XMLHttpRequest.prototype.send = function (body) {
                if ((this.__mmPartialData ?? []).includes(%s) && window.__mmHeldQueue.length === 0 && !window.__mmHeldOnce) {
                    window.__mmHeldOnce = true;
                    const onload = this.onload;
                    const onerror = this.onerror;
                    this.onload = () => {};
                    window.__mmHeldQueue.push({
                        release: () => { if (onload) { onload.call(this); } },
                        fail: () => { if (onerror) { onerror.call(this, new Event('error')); } },
                    });
                }
                return send.call(this, body);
            };
        })()
    JS, json_encode($prop, JSON_THROW_ON_ERROR), json_encode($prop, JSON_THROW_ON_ERROR));
}

test('the dashboard keeps an activity row that arrives during the reconnect reload', function (): void {
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('dashboard', absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(realtimeReconnectHoldScript('recentActivity'));

    // Written while the connection was down: the held response carries it.
    ActivityLog::factory()->create(['description' => 'Example missed activity.']);

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript('window.__mmHeldQueue.length === 1'));

    // Arrives after the server answered (the held response predates it).
    $webpage->script(echoEmitScript('activity', 'ActivityLogCreated', [
        'id' => 987654,
        'action' => 'example.action',
        'category' => 'activity',
        'description' => 'Example row during reload.',
        'user_name' => null,
        'service_id' => null,
        'service_name' => null,
        'service_type' => null,
        'subject_type' => null,
        'subject_id' => null,
        'metadata' => null,
        'created_at' => '2026-11-29T10:00:00.000000Z',
    ]));
    $webpage->script(confirmDialogWaitUntilScript("document.body.innerText.includes('Example row during reload.')"));
    $webpage->script('window.__mmReleaseHeld()');
    $webpage->script(confirmDialogWaitUntilScript('window.__mmHeldFinished'));
    $webpage->wait(1);

    $webpage->assertSee('Example missed activity.')
        ->assertSee('Example row during reload.')
        ->assertNoSmoke();
});

test('a reconnect buffer does not leak into a later page reseed', function (): void {
    EmbyActivity::factory()->count(26)->create();
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('monitoring.watch-history', absolute: false))
        ->assertNoSmoke()
        ->assertCount('[data-watch-row]', 25);
    $webpage->script(appHydratedScript());
    $webpage->script(realtimeReconnectHoldScript('activities'));

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript('window.__mmHeldQueue.length === 1'));
    $webpage->script(echoEmitScript('emby.activity', 'EmbyPlaybackUpdated', [
        'id' => 987654,
        'emby_user_link_id' => 1,
        'user_id' => null,
        'media_type' => 'Episode',
        'media_title' => 'Example Leaked Show',
        'series_title' => 'Example Leaked Series',
        'action' => 'stopped',
        'play_position' => 1_200_000_000,
        'duration_ticks' => 18_000_000_000,
        'emby_username' => 'Example User',
        'created_at' => '2026-11-29T10:00:00.000000Z',
        'updated_at' => '2026-11-29T10:00:00.000000Z',
    ], 2));
    $webpage->script(confirmDialogWaitUntilScript("document.body.innerText.includes('Example Leaked Show')"));

    // The reload fails: no reseed ever carries the buffered row.
    $webpage->script('window.__mmFailHeld()');
    $webpage->wait(1);

    $webpage->click('[data-watch-page="2"]');
    $webpage->script(confirmDialogWaitUntilScript("document.querySelectorAll('[data-watch-row]').length === 1"));
    $webpage->wait(1);

    // Back on page 1 the live list shows again: a leaked buffer would be in it.
    $webpage->click('[data-watch-page="1"]');
    $webpage->script(confirmDialogWaitUntilScript("document.querySelectorAll('[data-watch-row]').length === 25"));
    $webpage->wait(1);

    // (No assertNoSmoke: the failed reload is a deliberate network error.)
    $webpage->assertDontSee('Example Leaked Show');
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

test('now playing reloads its sessions after a reconnect', function (): void {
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

    // Started while the connection was down: no broadcast reaches the page.
    $sessions = [nowPlayingExampleSession()];

    $webpage->script(realtimeReconnectScript());
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-session-card]') !== null"));
    $webpage->wait(1.5);

    expect(realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'sessions'))->toHaveCount(1);
    $webpage->assertSee('Example Movie')
        ->assertNoSmoke();
});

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

    $webpage->script(realtimeReconnectScript());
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
    ]));
    $webpage->script(confirmDialogWaitUntilScript("document.querySelector('[data-session-card]') !== null"));

    expect(realtimeReconnectReloadsOf($webpage->script('window.__mmReloads'), 'sessions'))->not->toBeEmpty();
    $webpage->assertSee('Example Movie')
        ->assertNoSmoke();
});
