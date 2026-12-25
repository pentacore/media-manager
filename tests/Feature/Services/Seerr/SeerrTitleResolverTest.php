<?php

declare(strict_types=1);

use App\Models\ServiceConnection;
use App\Services\Seerr\SeerrClient;
use App\Services\Seerr\SeerrTitleResolver;
use Illuminate\Support\Facades\Http;

test('a title that could not be read is asked for again instead of kept as a placeholder', function (): void {
    $connection = ServiceConnection::factory()->seerr()->create(['url' => 'http://seerr.local:5055', 'api_key' => 'k']);
    $requests = [['type' => 'movie', 'media' => ['tmdbId' => 603, 'mediaType' => 'movie']]];
    $failing = true;
    Http::preventStrayRequests();
    Http::fake(['seerr.local:5055/api/v1/movie/603*' => function () use (&$failing) {
        return $failing ? Http::response([], 500) : Http::response(['id' => 603, 'title' => 'The Matrix']);
    }]);
    $titles = static fn (): array => array_column(resolve(SeerrTitleResolver::class)->resolve($connection, new SeerrClient($connection), $requests), 'title');

    expect($titles())->not->toBe(['The Matrix']);
    $failing = false;
    expect($titles())->toBe(['The Matrix']);
});
