<?php

declare(strict_types=1);

namespace App\Services\Arr;

use App\Cache\Services\RadarrCache;
use App\Cache\Services\SonarrCache;
use App\Enums\ServiceType;
use App\Models\ActionRequest;
use App\Models\ServiceConnection;
use App\Services\Actions\ActionExecutor;
use Illuminate\Http\Client\RequestException;
use InvalidArgumentException;

/**
 * Executes a remove_stuck_download ActionRequest: drops the stuck download's
 * queue record(s) from Sonarr/Radarr and — optionally, when payload.blocklist
 * is true — blocklists the release so it is never grabbed again. When
 * payload.search_replacement is true the arr immediately searches for a
 * replacement release after removal ("Blocklist and Search" when combined with
 * blocklist); otherwise no re-search is triggered. Used when the agent decides
 * a stuck import shouldn't be imported (e.g. "not an upgrade", or the release
 * itself is bad).
 *
 * Resolves the queue record id(s) from the downloadId server-side — the arr
 * queue-removal API is keyed by queue id, not downloadId, and a single
 * download can map to several queue rows (one per episode in a pack).
 */
class RemoveStuckDownloadActions implements ActionExecutor
{
    private const int QUEUE_PAGE_SIZE = 200;

    private const int MAX_QUEUE_PAGES = 25;

    public function __construct(private readonly ArrConnections $arrConnections) {}

    /**
     * @return array<string, mixed>
     */
    public function execute(ActionRequest $actionRequest): array
    {
        throw_if(
            $actionRequest->type !== 'remove_stuck_download',
            InvalidArgumentException::class,
            sprintf('RemoveStuckDownloadActions cannot execute type "%s"', $actionRequest->type),
        );

        $payload = $actionRequest->payload;
        $service = (string) ($payload['service'] ?? $actionRequest->target_service);
        $downloadId = (string) ($payload['download_id'] ?? '');
        $blocklist = ($payload['blocklist'] ?? null) === true;
        $searchReplacement = ($payload['search_replacement'] ?? null) === true;

        throw_if($downloadId === '', InvalidArgumentException::class, 'download_id is required');

        $type = match ($service) {
            'sonarr' => ServiceType::Sonarr,
            'radarr' => ServiceType::Radarr,
            default => throw new InvalidArgumentException(sprintf('Unsupported service "%s"', $service)),
        };

        $serviceConnection = ServiceConnection::resolvePinned($payload, $type);
        $client = $this->arrConnections->client($serviceConnection);

        $includeUnknown = $type === ServiceType::Sonarr ? 'includeUnknownSeriesItems' : 'includeUnknownMovieItems';
        $ids = [];
        $page = 0;

        do {
            $page++;
            $payloadQueue = $client->getQueue(['page' => $page, 'pageSize' => self::QUEUE_PAGE_SIZE, $includeUnknown => 'true']);
            $records = is_array($payloadQueue['records'] ?? null) ? $payloadQueue['records'] : [];

            foreach ($records as $record) {
                if (($record['downloadId'] ?? null) === $downloadId && isset($record['id'])) {
                    $ids[] = (int) $record['id'];
                }
            }
        } while (count($records) >= self::QUEUE_PAGE_SIZE && $page < self::MAX_QUEUE_PAGES);

        $ids = array_values(array_unique($ids));

        throw_if($ids === [], InvalidArgumentException::class, sprintf('No queue items matched download id "%s"', $downloadId));

        foreach ($ids as $index => $id) {
            // removeFromClient: evict the data; blocklist: ban the release when the
            // caller flags it as bad so the arr never grabs it again; skipRedownload:
            // skip the post-removal re-search unless the caller wants a replacement
            // grabbed (search_replacement → "Blocklist and Search" when combined).
            try {
                $client->removeQueueItem($id, removeFromClient: true, blocklist: $blocklist, skipRedownload: ! $searchReplacement);
            } catch (RequestException $requestException) {
                // Removing the first row drops the whole download, so the arr
                // answers 404 for the pack's other rows: they are already gone.
                throw_if($index === 0 || $requestException->response->status() !== 404, $requestException);
            }
        }

        $type === ServiceType::Sonarr
            ? new SonarrCache($serviceConnection)->bustAll()
            : new RadarrCache($serviceConnection)->bustAll();

        return [
            'service' => $service,
            'download_id' => $downloadId,
            'removed' => count($ids),
            'blocklist' => $blocklist,
            'search_replacement' => $searchReplacement,
        ];
    }
}
