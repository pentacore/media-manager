<?php

declare(strict_types=1);

use App\Enums\WhisparrVersion;
use App\Models\ServiceConnection;
use App\Models\User;
use Illuminate\Support\Facades\Http;

function libraryLiveReloadCountScript(string $only): string
{
    return sprintf("window.__mmReloads.filter((only) => only === '%s').length", $only);
}

/**
 * @return array<string, mixed>
 */
function libraryLiveProcessed(string $serviceType, int $serviceConnectionId): array
{
    return [
        'id' => 7001, 'service_connection_id' => $serviceConnectionId, 'service_type' => $serviceType,
        'event_type' => 'Download', 'processed_at' => '2026-10-12T10:00:00.000000Z',
    ];
}

test('the series list reloads only after a Sonarr webhook was processed', function (): void {
    $sonarr = ServiceConnection::factory()->sonarr()->create(['url' => 'http://sonarr.local:8989', 'api_key' => 'k']);
    Http::fake([
        'sonarr.local:8989/api/v3/series' => Http::response([[
            // Longer than "Example Show": the card's broken-poster fallback
            // shows the title lower-cased and truncated to 12 characters
            // (`item.title.toLowerCase().slice(0, 12)`), which collided
            // with the shorter title and tripped Playwright's strict mode
            // on assertSeeIn (two elements contain "example show").
            'id' => 1, 'title' => 'Example Show Series', 'titleSlug' => 'example-show-series', 'year' => 2024, 'status' => 'continuing',
            'monitored' => true, 'qualityProfileId' => 1, 'images' => [], 'seasons' => [],
            'statistics' => ['sizeOnDisk' => 0, 'episodeCount' => 0, 'episodeFileCount' => 0],
        ]]),
        'sonarr.local:8989/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'HD-1080p']]),
    ]);
    $this->actingAs(User::factory()->member()->create());

    $webpage = visit(route('media.series.index', absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-series-card="1"]', 'Example Show Series');
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // The page listens on the Sonarr channel, not Radarr's. (The old
    // WebhookReceived-on-dashboard case is dropped: the feature test pins the
    // listener's events to WebhookEventProcessed only.)
    $channels = $webpage->script(echoSubscribedChannelsScript('webhooks.sonarr', 'WebhookEventProcessed'));
    expect($channels)->toContain('private-webhooks.sonarr')
        ->not->toContain('private-webhooks.radarr');

    // Processed, but for another service (a Radarr connection that is not on this page).
    $webpage->script(echoEmitScript('webhooks.radarr', 'WebhookEventProcessed', libraryLiveProcessed('radarr', 2), 0));
    $webpage->wait(2);

    expect($webpage->script(libraryLiveReloadCountScript('series')))->toBe(0);

    $webpage->script(echoEmitScript('webhooks.sonarr', 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $sonarr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('series'))));

    expect($webpage->script(libraryLiveReloadCountScript('series')))->toBe(1);
    $webpage->assertNoSmoke();
});

test('the movie list reloads after a Radarr webhook was processed', function (): void {
    $radarr = ServiceConnection::factory()->radarr()->create(['url' => 'http://radarr.local:7878', 'api_key' => 'k']);
    Http::fake([
        'radarr.local:7878/api/v3/movie' => Http::response([[
            'id' => 1, 'title' => 'Example Movie', 'year' => 2024, 'monitored' => true, 'hasFile' => false,
            'qualityProfileId' => 1, 'images' => [], 'sizeOnDisk' => 0,
        ]]),
        'radarr.local:7878/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'HD-1080p']]),
    ]);
    $this->actingAs(User::factory()->member()->create());

    $webpage = visit(route('media.movies.index', absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-movie-card="1"]', 'Example Movie');
    $webpage->script(reloadRecorderScript());

    $webpage->script(echoEmitScript('webhooks.radarr', 'WebhookEventProcessed', libraryLiveProcessed('radarr', $radarr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('movies'))));

    expect($webpage->script(libraryLiveReloadCountScript('movies')))->toBe(1);
});

test('the Seerr requests list reloads after a Seerr webhook was processed', function (): void {
    $seerr = ServiceConnection::factory()->seerr()->create(['url' => 'http://seerr.local:5055', 'api_key' => 'k']);
    Http::fake([
        'seerr.local:5055/api/v1/request/count' => Http::response(['total' => 0, 'pending' => 0, 'approved' => 0, 'declined' => 0]),
        'seerr.local:5055/api/v1/request*' => Http::response(['pageInfo' => ['page' => 1, 'pages' => 1, 'pageSize' => 50, 'results' => 0], 'results' => []]),
    ]);
    $this->actingAs(User::factory()->member()->create());

    $webpage = visit(route('media.requests.index', absolute: false))
        ->assertNoSmoke()
        ->assertSee('No requests in this view.');
    $webpage->script(reloadRecorderScript());

    $webpage->script(echoEmitScript('webhooks.seerr', 'WebhookEventProcessed', libraryLiveProcessed('seerr', $seerr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('requests,summary'))));

    expect($webpage->script(libraryLiveReloadCountScript('requests,summary')))->toBe(1);
});

test('the Whisparr library and title page reload after a Whisparr webhook was processed', function (): void {
    $whisparr = ServiceConnection::factory()->whisparr()->whisparrVersion(WhisparrVersion::V3)->create(['url' => 'http://whisparr.local:6969', 'api_key' => 'k']);
    $scene = ['id' => 21, 'title' => 'Example Scene', 'year' => 2024, 'monitored' => true, 'hasFile' => false, 'qualityProfileId' => 1, 'images' => []];
    Http::fake([
        'whisparr.local:6969/api/v3/movie/21*' => Http::response($scene),
        'whisparr.local:6969/api/v3/movie' => Http::response([$scene]),
        'whisparr.local:6969/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'Any']]),
    ]);
    $this->actingAs(User::factory()->admin()->create());

    $webpage = visit(route('media.whisparr.index', absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-whisparr-card="21"]', 'Example Scene');
    $webpage->script(reloadRecorderScript());
    $webpage->script(echoEmitScript('webhooks.whisparr', 'WebhookEventProcessed', libraryLiveProcessed('whisparr', $whisparr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('library'))));

    expect($webpage->script(libraryLiveReloadCountScript('library')))->toBe(1);

    $title = visit(route('media.whisparr.show', ['id' => 21], absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-whisparr-show-title]', 'Example Scene');
    $title->script(reloadRecorderScript());
    $title->script(echoEmitScript('webhooks.whisparr.'.$whisparr->id, 'WebhookEventProcessed', libraryLiveProcessed('whisparr', $whisparr->id)));
    $title->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('item'))));

    expect($title->script(libraryLiveReloadCountScript('item')))->toBe(1);
});

test('a Whisparr V2 title page reloads its scenes after a processed webhook', function (): void {
    $whisparr = ServiceConnection::factory()->whisparr()->whisparrVersion(WhisparrVersion::V2)->create(['url' => 'http://whisparr.local:6969', 'api_key' => 'k']);
    Http::fake([
        'whisparr.local:6969/api/v3/series/31*' => Http::response(['id' => 31, 'title' => 'Example Site', 'year' => 2024, 'monitored' => true, 'qualityProfileId' => 1, 'images' => [], 'statistics' => ['episodeCount' => 0, 'episodeFileCount' => 0, 'sizeOnDisk' => 0]]),
        'whisparr.local:6969/api/v3/episode*' => Http::response([]),
        'whisparr.local:6969/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'Any']]),
    ]);
    $this->actingAs(User::factory()->admin()->create());

    $title = visit(route('media.whisparr.show', ['id' => 31], absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-whisparr-show-title]', 'Example Site');
    $title->script(appHydratedScript());
    $title->script(reloadRecorderScript());
    $title->script(echoEmitScript('webhooks.whisparr.'.$whisparr->id, 'WebhookEventProcessed', libraryLiveProcessed('whisparr', $whisparr->id)));
    $title->script(confirmDialogWaitUntilScript("window.__mmReloads.some((only) => only.split(',').includes('scenes'))"));
    $title->wait(1.5);

    $reloads = $title->script('window.__mmReloads');
    expect($reloads)->toHaveCount(1)
        ->and(explode(',', (string) $reloads[0]))->toContain('item', 'scenes');
});

test('a Whisparr V3 title page records no scenes reload after a processed webhook', function (): void {
    $whisparr = ServiceConnection::factory()->whisparr()->whisparrVersion(WhisparrVersion::V3)->create(['url' => 'http://whisparr.local:6969', 'api_key' => 'k']);
    Http::fake([
        'whisparr.local:6969/api/v3/movie/21*' => Http::response(['id' => 21, 'title' => 'Example Scene', 'year' => 2024, 'monitored' => true, 'hasFile' => false, 'qualityProfileId' => 1, 'images' => []]),
        'whisparr.local:6969/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'Any']]),
    ]);
    $this->actingAs(User::factory()->admin()->create());

    $title = visit(route('media.whisparr.show', ['id' => 21], absolute: false))
        ->assertNoSmoke()
        ->assertSeeIn('[data-whisparr-show-title]', 'Example Scene');
    $title->script(appHydratedScript());
    $title->script(reloadRecorderScript());
    $title->script(echoEmitScript('webhooks.whisparr.'.$whisparr->id, 'WebhookEventProcessed', libraryLiveProcessed('whisparr', $whisparr->id)));
    $title->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('item'))));
    $title->wait(1.5);

    expect($title->script('window.__mmReloads'))->toBe(['item']);
});

test('a series page reloads only after its own Sonarr connection processed a webhook', function (): void {
    $sonarr = ServiceConnection::factory()->sonarr()->create(['url' => 'http://sonarr.local:8989', 'api_key' => 'k']);
    Http::fake([
        'sonarr.local:8989/api/v3/series/7' => Http::response([
            'id' => 7, 'title' => 'Example Show Series', 'titleSlug' => 'example-show-series', 'year' => 2024, 'status' => 'continuing',
            'monitored' => true, 'qualityProfileId' => 1, 'images' => [], 'seasons' => [],
            'statistics' => ['sizeOnDisk' => 0, 'episodeCount' => 0, 'episodeFileCount' => 0],
        ]),
        'sonarr.local:8989/api/v3/episode*' => Http::response([]),
        'sonarr.local:8989/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'HD-1080p']]),
    ]);
    $this->actingAs(User::factory()->member()->create());

    $webpage = visit(route('media.series.show', ['id' => 7], absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // Another Sonarr connection, then another service: neither is this page's.
    $channels = $webpage->script(echoSubscribedChannelsScript('webhooks.sonarr.'.$sonarr->id, 'WebhookEventProcessed'));
    expect($channels)->toContain('private-webhooks.sonarr.'.$sonarr->id)
        ->not->toContain('private-webhooks.sonarr')
        ->not->toContain('private-webhooks.sonarr.'.($sonarr->id + 1000))
        ->not->toContain('private-webhooks.radarr.'.$sonarr->id);
    $webpage->script(echoEmitScript('webhooks.sonarr.'.($sonarr->id + 1000), 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $sonarr->id + 1000), 0));
    $webpage->script(echoEmitScript('webhooks.radarr.'.$sonarr->id, 'WebhookEventProcessed', libraryLiveProcessed('radarr', $sonarr->id), 0));
    $webpage->wait(2);

    expect($webpage->script(libraryLiveReloadCountScript('series,episodes')))->toBe(0);

    $webpage->script(echoEmitScript('webhooks.sonarr.'.$sonarr->id, 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $sonarr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('series,episodes'))));

    expect($webpage->script(libraryLiveReloadCountScript('series,episodes')))->toBe(1);
    $webpage->assertNoSmoke();
});

test('a movie page reloads for a viewer after its Radarr connection processed a webhook', function (): void {
    $radarr = ServiceConnection::factory()->radarr()->create(['url' => 'http://radarr.local:7878', 'api_key' => 'k']);
    Http::fake([
        'radarr.local:7878/api/v3/movie/42' => Http::response([
            'id' => 42, 'title' => 'Example Movie Title', 'titleSlug' => 'example-movie-title', 'year' => 2021, 'monitored' => true,
            'hasFile' => false, 'qualityProfileId' => 1, 'sizeOnDisk' => 0, 'images' => [],
        ]),
        'radarr.local:7878/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'HD-1080p']]),
    ]);
    $this->actingAs(User::factory()->create());

    $webpage = visit(route('media.movies.show', ['id' => 42], absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    $webpage->script(echoEmitScript('webhooks.radarr.'.$radarr->id, 'WebhookEventProcessed', libraryLiveProcessed('radarr', $radarr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('movie'))));

    expect($webpage->script(libraryLiveReloadCountScript('movie')))->toBe(1);
    $webpage->assertNoSmoke();
});

test('a series page ignores a webhook from another Sonarr connection', function (): void {
    $sonarr = ServiceConnection::factory()->sonarr()->create(['url' => 'http://sonarr.local:8989', 'api_key' => 'k']);
    $other = ServiceConnection::factory()->sonarr()->create(['url' => 'http://sonarr-two.local:8989', 'api_key' => 'k', 'is_active' => false]);
    Http::fake([
        'sonarr.local:8989/api/v3/series/7' => Http::response([
            'id' => 7, 'title' => 'Example Show Series', 'titleSlug' => 'example-show-series', 'year' => 2024, 'status' => 'continuing',
            'monitored' => true, 'qualityProfileId' => 1, 'images' => [], 'seasons' => [],
            'statistics' => ['sizeOnDisk' => 0, 'episodeCount' => 0, 'episodeFileCount' => 0],
        ]),
        'sonarr.local:8989/api/v3/episode*' => Http::response([]),
        'sonarr.local:8989/api/v3/qualityprofile' => Http::response([['id' => 1, 'name' => 'HD-1080p']]),
    ]);
    $this->actingAs(User::factory()->member()->create());

    $webpage = visit(route('media.series.show', ['id' => 7], absolute: false))->assertNoSmoke();
    $webpage->script(appHydratedScript());
    $webpage->script(reloadRecorderScript());

    // The other connection's event reaches its own channel and the service-wide
    // one, neither of which this page listens on.
    $channels = $webpage->script(echoSubscribedChannelsScript('webhooks.sonarr.'.$sonarr->id, 'WebhookEventProcessed'));
    expect($channels)->toContain('private-webhooks.sonarr.'.$sonarr->id)
        ->not->toContain('private-webhooks.sonarr')
        ->not->toContain('private-webhooks.sonarr.'.$other->id);
    $webpage->script(echoEmitScript('webhooks.sonarr.'.$other->id, 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $other->id), 0));
    $webpage->script(echoEmitScript('webhooks.sonarr', 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $other->id), 0));
    $webpage->wait(2);

    expect($webpage->script(libraryLiveReloadCountScript('series,episodes')))->toBe(0);

    // The page's own connection channel still reloads it.
    $webpage->script(echoEmitScript('webhooks.sonarr.'.$sonarr->id, 'WebhookEventProcessed', libraryLiveProcessed('sonarr', $sonarr->id)));
    $webpage->script(confirmDialogWaitUntilScript(sprintf('%s > 0', libraryLiveReloadCountScript('series,episodes'))));

    expect($webpage->script(libraryLiveReloadCountScript('series,episodes')))->toBe(1);
});
