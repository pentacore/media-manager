<?php

declare(strict_types=1);

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\MediaReplacementAttempt;
use App\Models\User;
use App\Services\HostMonitoring\AgentRelease;
use App\Settings\MonitoringSettings;
use Illuminate\Cache\Events\CacheHit;
use Illuminate\Cache\Events\CacheMissed;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Testing\TestResponse;

beforeEach(function (): void {
    config()->set('inertia.ssr.enabled', false);
    config()->set('inertia.testing.ensure_pages_exist', false);
    Cache::flush();
    $this->actingAs(User::factory()->admin()->create());
});

/**
 * An Inertia visit, optionally a partial reload of one component.
 *
 * @return TestResponse<JsonResponse>
 */
function lazyPropsVisit(string $url, ?string $component = null, ?string $only = null)
{
    $headers = ['X-Inertia' => 'true', 'X-Inertia-Version' => (string) new HandleInertiaRequests()->version(request())];

    if ($component !== null && $only !== null) {
        $headers['X-Inertia-Partial-Component'] = $component;
        $headers['X-Inertia-Partial-Data'] = $only;
    }

    return test()->get($url, $headers)->assertOk();
}

/**
 * @return list<string>
 */
function queriesDuring(Closure $callback): array
{
    DB::flushQueryLog();
    DB::enableQueryLog();
    $callback();

    return array_column(DB::getQueryLog(), 'query');
}

test('a live reload of the attempts list does not build the filter props', function (): void {
    MediaReplacementAttempt::factory()->create();
    $url = route('admin.media-replacement.attempts.index', absolute: false);

    $queries = queriesDuring(function () use ($url, &$response): void {
        $response = lazyPropsVisit($url, 'Admin/MediaReplacement/Attempts/Index', 'attempts');
    });

    // The attempts rows eager-load their service by key (one query); the filter
    // options' own query orders by name, so it is the one that must not run.
    expect(array_filter($queries, fn (string $q): bool => str_contains($q, 'order by "name"') || str_contains($q, 'order by `name`')))->toBeEmpty()
        ->and($response->json('props'))->toHaveKey('attempts')
        ->and($response->json('props'))->not->toHaveKeys(['filters', 'filterOptions']);
});

test('the attempts list still returns the filter props on a full load', function (): void {
    $attempt = MediaReplacementAttempt::factory()->create();

    $props = lazyPropsVisit(route('admin.media-replacement.attempts.index', absolute: false))->json('props');

    expect($props['filters'])->toHaveKey('status')
        ->and($props['filterOptions']['services'])->toHaveCount(1)
        ->and($props['filterOptions']['services'][0]['id'])->toBe($attempt->service_connection_id);
});

test('a live reload of the attempt page loads the relations only for the live prop', function (): void {
    $attempt = MediaReplacementAttempt::factory()->create();
    $url = route('admin.media-replacement.attempts.show', $attempt, absolute: false);

    $queries = queriesDuring(fn () => lazyPropsVisit($url, 'Admin/MediaReplacement/Attempts/Show', 'somethingElse'));

    expect(array_filter($queries, fn (string $q): bool => str_contains($q, 'service_connections') || str_contains($q, 'action_requests')))->toBeEmpty();

    $props = lazyPropsVisit($url, 'Admin/MediaReplacement/Attempts/Show', 'attempt')->json('props');
    expect($props['attempt']['id'])->toBe($attempt->id)
        ->and($props['attempt']['action_request']['status'])->toBe('pending');

    $full = lazyPropsVisit($url)->json('props');
    expect($full['attempt']['service']['id'])->toBe($attempt->service_connection_id);
});

test('a live reload of the servers list skips the agent version and the watcher', function (): void {
    // No server rows: each row reads the release for its outdated flag, which would hide the eager read.
    Cache::put(AgentRelease::CACHE_KEY, '1.2.3');
    $url = route('admin.servers.index', absolute: false);

    $read = [];
    Event::listen([CacheHit::class, CacheMissed::class], function (CacheHit|CacheMissed $event) use (&$read): void {
        $read[] = $event->key;
    });
    $this->mock(MonitoringSettings::class)->shouldNotReceive('pushUrlHint', 'pushUrlSource', 'hasEnvironmentPushUrl');

    $props = lazyPropsVisit($url, 'Admin/Servers/Index', 'servers')->json('props');

    expect($read)->not->toContain(AgentRelease::CACHE_KEY)
        ->and($props)->toHaveKey('servers')
        ->and($props)->not->toHaveKeys(['latestAgentVersion', 'watcher']);
});

test('the servers list still returns the agent version and the watcher on a full load', function (): void {
    Cache::put(AgentRelease::CACHE_KEY, '1.2.3');

    $props = lazyPropsVisit(route('admin.servers.index', absolute: false))->json('props');

    expect($props['latestAgentVersion'])->toBe('1.2.3')
        ->and($props['watcher'])->toHaveKeys(['push_url_set', 'push_url_hint', 'push_url_source', 'environment_push_url_set']);
});
