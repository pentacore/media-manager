<?php

declare(strict_types=1);

namespace App\Http\Controllers\Emby;

use App\Broadcasting\LiveChannels;
use App\Enums\ServiceType;
use App\Events\EmbyPlaybackUpdated;
use App\Http\Controllers\Controller;
use App\Models\ServiceConnection;
use App\Services\Emby\EmbyClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class NowPlayingController extends Controller
{
    public function __invoke(): Response|RedirectResponse
    {
        $connection = ServiceConnection::findActive(ServiceType::Emby);

        if (! $connection instanceof ServiceConnection) {
            return $this->noActiveConnectionRedirect(ServiceType::Emby);
        }

        return Inertia::render('Emby/NowPlaying', [
            'connection' => [
                'url' => $connection->linkUrl(),
            ],
            'sessions' => Inertia::defer(function () use ($connection): array {
                try {
                    $sessions = new EmbyClient($connection)->getActiveSessions();
                } catch (RequestException|ConnectionException) {
                    return [];
                }

                return array_values(array_map(fn (array $s): array => [
                    'id' => $s['Id'] ?? null,
                    'user_name' => $s['UserName'] ?? null,
                    'client' => $s['Client'] ?? null,
                    'device_name' => $s['DeviceName'] ?? null,
                    'now_playing' => [
                        'id' => $s['NowPlayingItem']['Id'] ?? null,
                        'name' => $s['NowPlayingItem']['Name'] ?? null,
                        'type' => $s['NowPlayingItem']['Type'] ?? null,
                        'series_name' => $s['NowPlayingItem']['SeriesName'] ?? null,
                        'run_time_ticks' => $s['NowPlayingItem']['RunTimeTicks'] ?? null,
                    ],
                    'play_state' => isset($s['PlayState']) ? [
                        'position_ticks' => $s['PlayState']['PositionTicks'] ?? null,
                        'is_paused' => $s['PlayState']['IsPaused'] ?? false,
                    ] : null,
                ], array_filter($sessions, fn (array $s): bool => isset($s['NowPlayingItem']))));
            })->live(on: EmbyPlaybackUpdated::class, channel: LiveChannels::embyActivity(), throttle: 1500),
        ]);
    }
}
