<?php

declare(strict_types=1);

namespace App\Http\Controllers\Media;

use App\Enums\ServiceType;
use App\Http\Controllers\Controller;
use App\Models\IndexedMovie;
use App\Models\IndexedSeries;
use App\Models\ServiceConnection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class InstantSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:1', 'max:200'],
        ]);

        $term = trim((string) $request->query('q'));
        $limit = (int) config('mediamanager.search.instant_max_results', 8);
        $driver = config('mediamanager.search.driver', 'typesense');

        if ($term === '' || $driver !== 'typesense') {
            return new JsonResponse(['series' => [], 'movies' => []]);
        }

        try {
            $series = $this->search(IndexedSeries::class, ServiceType::Sonarr, $term, $limit);
            $movies = $this->search(IndexedMovie::class, ServiceType::Radarr, $term, $limit);
        } catch (Throwable $throwable) {
            Log::warning('InstantSearch query failed.', [
                'exception' => $throwable::class,
                'message' => $throwable->getMessage(),
            ]);

            return new JsonResponse(['series' => [], 'movies' => [], 'error' => 'Search is temporarily unavailable.'], 503);
        }

        return new JsonResponse([
            'series' => $series->map(static fn (IndexedSeries $indexedSeries): array => [
                'id' => $indexedSeries->sonarr_id,
                'title' => $indexedSeries->title,
                'year' => $indexedSeries->year,
                'title_slug' => $indexedSeries->title_slug,
                'poster_url' => $indexedSeries->poster_url,
                'kind' => 'series',
            ])->all(),
            'movies' => $movies->map(static fn (IndexedMovie $indexedMovie): array => [
                'id' => $indexedMovie->radarr_id,
                'title' => $indexedMovie->title,
                'year' => $indexedMovie->year,
                'title_slug' => $indexedMovie->title_slug,
                'poster_url' => $indexedMovie->poster_url,
                'kind' => 'movie',
            ])->all(),
        ]);
    }

    /**
     * Only the active connection's titles: a hit carries just the Sonarr or
     * Radarr id, which the title page looks up on that connection, and ids
     * overlap between two instances of the same service.
     *
     * @template TModel of IndexedSeries|IndexedMovie
     *
     * @param  class-string<TModel>  $model
     * @return Collection<int, TModel>
     */
    private function search(string $model, ServiceType $serviceType, string $term, int $limit): Collection
    {
        $connection = ServiceConnection::findActive($serviceType);

        if (! $connection instanceof ServiceConnection) {
            return new Collection;
        }

        /** @var Collection<int, TModel> $hits */
        $hits = $model::search($term)
            ->where('service_connection_id', $connection->id)
            ->take($limit)
            ->get();

        return $hits;
    }
}
