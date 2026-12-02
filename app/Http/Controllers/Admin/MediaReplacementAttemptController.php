<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Broadcasting\LiveChannels;
use App\Enums\ActionRequestStatus;
use App\Enums\MediaReplacementScope;
use App\Enums\MediaReplacementStatus;
use App\Enums\ServiceType;
use App\Events\MediaReplacementAttemptChanged;
use App\Http\Controllers\Controller;
use App\Models\MediaReplacementAttempt;
use App\Models\ServiceConnection;
use App\Models\User;
use App\Services\MediaReplacement\MediaReplacementOperatorActions;
use App\Services\MediaReplacement\OperatorActionResult;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MediaReplacementAttemptController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString();
        $scope = $request->string('scope')->toString();
        $serviceId = $request->integer('service_id');
        $search = trim($request->string('search')->toString());
        $unacknowledged = $request->boolean('unacknowledged');

        // Unknown filter values are dropped, not matched — a stale link must
        // never render an empty page that looks like "no attempts".
        $status = in_array($status, MediaReplacementStatus::values(), true) ? $status : '';
        $scope = in_array($scope, MediaReplacementScope::values(), true) ? $scope : '';

        return Inertia::render('Admin/MediaReplacement/Attempts/Index', [
            'attempts' => Inertia::live(function () use ($status, $scope, $serviceId, $search, $unacknowledged): array {
                $lengthAwarePaginator = $this->buildBuilder($status, $scope, $serviceId, $search, $unacknowledged)
                    ->with(['serviceConnection:id,name,type', 'actionRequest:id,status'])
                    ->paginate(50)
                    ->withQueryString();

                return [
                    'data' => $lengthAwarePaginator->getCollection()->map($this->row(...))->all(),
                    'links' => $lengthAwarePaginator->linkCollection()->toArray(),
                    'meta' => [
                        'current_page' => $lengthAwarePaginator->currentPage(),
                        'last_page' => $lengthAwarePaginator->lastPage(),
                        'total' => $lengthAwarePaginator->total(),
                        'per_page' => $lengthAwarePaginator->perPage(),
                    ],
                ];
            }, on: MediaReplacementAttemptChanged::class, channel: LiveChannels::mediaReplacement()),
            // Closures, so a live reload of `attempts` skips them (and the services query).
            'filters' => fn (): array => [
                'status' => $status !== '' ? $status : null,
                'scope' => $scope !== '' ? $scope : null,
                'service_id' => $serviceId > 0 ? $serviceId : null,
                'search' => $search,
                'unacknowledged' => $unacknowledged,
            ],
            'filterOptions' => fn (): array => [
                'statuses' => array_map(
                    static fn (MediaReplacementStatus $mediaReplacementStatus): array => ['value' => $mediaReplacementStatus->value, 'label' => $mediaReplacementStatus->label()],
                    MediaReplacementStatus::cases(),
                ),
                'scopes' => array_map(
                    static fn (MediaReplacementScope $mediaReplacementScope): array => ['value' => $mediaReplacementScope->value, 'label' => $mediaReplacementScope->label()],
                    MediaReplacementScope::cases(),
                ),
                'services' => ServiceConnection::query()
                    ->whereIn('id', MediaReplacementAttempt::query()->select('service_connection_id'))
                    ->orderBy('name')
                    ->get(['id', 'name', 'type'])
                    ->map(fn (ServiceConnection $serviceConnection): array => [
                        'id' => $serviceConnection->id,
                        'name' => $serviceConnection->name,
                        'type' => $serviceConnection->type->value,
                    ])
                    ->all(),
            ],
            'statusCounts' => Inertia::live(fn (): array => $this->statusCounts(), on: MediaReplacementAttemptChanged::class, channel: LiveChannels::mediaReplacement()),
        ]);
    }

    public function show(MediaReplacementAttempt $mediaReplacementAttempt): Response
    {
        return Inertia::render('Admin/MediaReplacement/Attempts/Show', [
            'attempt' => Inertia::live(function () use ($mediaReplacementAttempt): array {
                $mediaReplacementAttempt->load(['serviceConnection:id,name,type', 'actionRequest:id,status', 'acknowledgedBy:id,name']);

                $target = $this->arrayOrEmpty($mediaReplacementAttempt->target);
                $serviceConnection = $mediaReplacementAttempt->serviceConnection;
                $downloadId = $this->stringOrNull($mediaReplacementAttempt->download_id);

                return [
                    'id' => $mediaReplacementAttempt->id,
                    'action_request_id' => $mediaReplacementAttempt->action_request_id,
                    'status' => $mediaReplacementAttempt->status->value,
                    'failure_reason' => $mediaReplacementAttempt->failure_reason,
                    'scope' => $mediaReplacementAttempt->scope,
                    'service' => $serviceConnection === null ? null : [
                        'id' => $serviceConnection->id,
                        'name' => $serviceConnection->name,
                        'type' => $serviceConnection->type->value,
                    ],
                    'display_name' => $this->stringOrNull($target['display_name'] ?? null),
                    'season_number' => is_int($target['season_number'] ?? null) ? $target['season_number'] : null,
                    'episode_numbers' => array_values(array_filter(is_array($target['episode_numbers'] ?? null) ? $target['episode_numbers'] : [], is_int(...))),
                    'timeline' => [
                        'created_at' => $mediaReplacementAttempt->created_at?->toIso8601String(),
                        'started_at' => $mediaReplacementAttempt->started_at?->toIso8601String(),
                        'grab_attempted_at' => $mediaReplacementAttempt->grab_attempted_at?->toIso8601String(),
                        'grab_accepted_at' => $mediaReplacementAttempt->grab_accepted_at?->toIso8601String(),
                        'cleanup_completed_at' => $mediaReplacementAttempt->cleanup_completed_at?->toIso8601String(),
                        'completed_at' => $mediaReplacementAttempt->completed_at?->toIso8601String(),
                    ],
                    'download_id' => $downloadId,
                    'target' => $target,
                    'candidate' => $this->arrayOrEmpty($mediaReplacementAttempt->candidate),
                    'verification' => $mediaReplacementAttempt->verification,
                    'required_languages' => $this->stringList($mediaReplacementAttempt->required_languages),
                    'monitoring' => [
                        'was_monitored' => $mediaReplacementAttempt->was_monitored,
                        'monitoring_suspended' => $mediaReplacementAttempt->monitoring_suspended,
                    ],
                    'acknowledged' => $mediaReplacementAttempt->acknowledged_at === null ? null : [
                        'at' => $mediaReplacementAttempt->acknowledged_at->toIso8601String(),
                        'by_name' => $mediaReplacementAttempt->acknowledgedBy?->name,
                    ],
                    'action_request' => [
                        'id' => $mediaReplacementAttempt->action_request_id,
                        'status' => $mediaReplacementAttempt->actionRequest->status->value,
                    ],
                    'links' => [
                        'media' => $this->mediaLink($target, $serviceConnection),
                        'action_request' => route('actions.requests.index', ['request' => $mediaReplacementAttempt->action_request_id]),
                        'grab_queue' => $downloadId === null ? null : route('media.library.activity.queue'),
                    ],
                    'can' => $this->abilities($mediaReplacementAttempt),
                ];
            }, on: MediaReplacementAttemptChanged::class, channel: LiveChannels::mediaReplacementAttempt($mediaReplacementAttempt->id)),
        ]);
    }

    public function acknowledge(
        Request $request,
        MediaReplacementAttempt $mediaReplacementAttempt,
        MediaReplacementOperatorActions $mediaReplacementOperatorActions,
    ): RedirectResponse {
        abort_unless($this->abilities($mediaReplacementAttempt)['acknowledge'], 409);
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $this->flashResult($mediaReplacementOperatorActions->acknowledge($mediaReplacementAttempt, $user));
    }

    public function restoreMonitoring(
        MediaReplacementAttempt $mediaReplacementAttempt,
        MediaReplacementOperatorActions $mediaReplacementOperatorActions,
    ): RedirectResponse {
        abort_unless($this->abilities($mediaReplacementAttempt)['restore_monitoring'], 409);

        return $this->flashResult($mediaReplacementOperatorActions->restoreMonitoring($mediaReplacementAttempt));
    }

    public function cancel(
        MediaReplacementAttempt $mediaReplacementAttempt,
        MediaReplacementOperatorActions $mediaReplacementOperatorActions,
    ): RedirectResponse {
        abort_unless($this->abilities($mediaReplacementAttempt)['cancel'], 409);

        return $this->flashResult($mediaReplacementOperatorActions->cancel($mediaReplacementAttempt));
    }

    private function flashResult(OperatorActionResult $operatorActionResult): RedirectResponse
    {
        Inertia::flash('toast', [
            'type' => $operatorActionResult->ok ? 'success' : 'error',
            'message' => $operatorActionResult->message,
        ]);

        return back();
    }

    /**
     * The same predicates the write actions enforce, so the page never offers
     * a button the server would refuse.
     *
     * @return array{retry: bool, restore_monitoring: bool, acknowledge: bool, cancel: bool}
     */
    private function abilities(MediaReplacementAttempt $mediaReplacementAttempt): array
    {
        return [
            'retry' => $mediaReplacementAttempt->status === MediaReplacementStatus::Failed
                && $mediaReplacementAttempt->actionRequest->status === ActionRequestStatus::Failed,
            'restore_monitoring' => $mediaReplacementAttempt->status->isTerminal()
                && $mediaReplacementAttempt->monitoring_suspended === true,
            'acknowledge' => $mediaReplacementAttempt->status === MediaReplacementStatus::NeedsAttention
                && $mediaReplacementAttempt->acknowledged_at === null,
            'cancel' => in_array($mediaReplacementAttempt->status, [MediaReplacementStatus::Requested, MediaReplacementStatus::Downloading], true),
        ];
    }

    /**
     * @param  array<string, mixed>  $target
     */
    private function mediaLink(array $target, ?ServiceConnection $serviceConnection): ?string
    {
        $service = $target['service'] ?? $serviceConnection?->type->value;

        if ($service === ServiceType::Radarr->value) {
            $movieId = $target['movie_id'] ?? null;

            return is_int($movieId) && $movieId > 0 ? route('media.movies.show', ['id' => $movieId]) : null;
        }

        $seriesId = $target['series_id'] ?? null;

        return is_int($seriesId) && $seriesId > 0 ? route('media.series.show', ['id' => $seriesId]) : null;
    }

    /**
     * @return Builder<MediaReplacementAttempt>
     */
    private function buildBuilder(string $status, string $scope, int $serviceId, string $search, bool $unacknowledged): Builder
    {
        $builder = MediaReplacementAttempt::query()->latest();

        if ($status !== '') {
            $builder->where('status', $status);
        }

        if ($scope !== '') {
            $builder->where('scope', $scope);
        }

        if ($serviceId > 0) {
            $builder->where('service_connection_id', $serviceId);
        }

        if ($unacknowledged) {
            $builder->whereNull('acknowledged_at');
        }

        if ($search !== '') {
            // PostgreSQL JSON text extraction; LIKE metacharacters escaped so the
            // operator's text is matched literally.
            $like = sprintf('%%%s%%', addcslashes($search, '%_\\'));
            $builder->where(function (Builder $builder) use ($like): void {
                $builder->whereRaw("target->>'display_name' ILIKE ?", [$like])
                    ->orWhereRaw("candidate->>'title' ILIKE ?", [$like]);
            });
        }

        return $builder;
    }

    /**
     * Per-status totals for the count strip, independent of the active
     * filters (same contract as the Action Queue's statusCounts), plus the
     * open-attention number the badges use.
     *
     * @return array<string, int>
     */
    private function statusCounts(): array
    {
        $counts = MediaReplacementAttempt::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $out = [];
        foreach (MediaReplacementStatus::cases() as $mediaReplacementStatus) {
            $out[$mediaReplacementStatus->value] = (int) ($counts[$mediaReplacementStatus->value] ?? 0);
        }

        $out['attention_unacknowledged'] = MediaReplacementAttempt::unacknowledgedAttentionCount();

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    private function row(MediaReplacementAttempt $mediaReplacementAttempt): array
    {
        $target = $this->arrayOrEmpty($mediaReplacementAttempt->target);
        $candidate = $this->arrayOrEmpty($mediaReplacementAttempt->candidate);
        $verification = is_array($mediaReplacementAttempt->verification) ? $mediaReplacementAttempt->verification : null;

        return [
            'id' => $mediaReplacementAttempt->id,
            'action_request_id' => $mediaReplacementAttempt->action_request_id,
            'action_request_status' => $mediaReplacementAttempt->actionRequest->status->value,
            'status' => $mediaReplacementAttempt->status->value,
            'failure_reason' => $mediaReplacementAttempt->failure_reason,
            'scope' => $mediaReplacementAttempt->scope,
            'service_name' => $mediaReplacementAttempt->serviceConnection?->name,
            'service_type' => $mediaReplacementAttempt->serviceConnection?->type->value,
            'display_name' => $this->stringOrNull($target['display_name'] ?? null),
            'season_number' => is_int($target['season_number'] ?? null) ? $target['season_number'] : null,
            'episode_numbers' => array_values(array_filter(is_array($target['episode_numbers'] ?? null) ? $target['episode_numbers'] : [], is_int(...))),
            'candidate_title' => $this->stringOrNull($candidate['title'] ?? null),
            'candidate_release_group' => $this->stringOrNull($candidate['release_group'] ?? null),
            'candidate_quality' => $this->qualityName($candidate['quality'] ?? null),
            'required_languages' => $this->stringList($mediaReplacementAttempt->required_languages),
            'verification' => $verification === null ? null : [
                'subtitles_checked' => ($verification['subtitles_checked'] ?? null) === true,
                'found' => $this->stringList($verification['found'] ?? null),
                'missing' => $this->stringList($verification['missing'] ?? null),
            ],
            'monitoring_suspended' => $mediaReplacementAttempt->monitoring_suspended === true,
            'acknowledged_at' => $mediaReplacementAttempt->acknowledged_at?->toIso8601String(),
            'started_at' => $mediaReplacementAttempt->started_at?->toIso8601String(),
            'completed_at' => $mediaReplacementAttempt->completed_at?->toIso8601String(),
            'created_at' => $mediaReplacementAttempt->created_at?->toIso8601String(),
        ];
    }

    /**
     * A JSON column read back as an array, or an empty one when the stored
     * value is not an array.
     *
     * @return array<mixed>
     */
    private function arrayOrEmpty(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }

    private function stringOrNull(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    /**
     * Quality arrives as a plain name from the inspector or as an arr
     * `{quality: {name}}` object from a raw release; render either.
     */
    private function qualityName(mixed $value): ?string
    {
        if (is_array($value)) {
            return $this->stringOrNull($value['name'] ?? ($value['quality']['name'] ?? null));
        }

        return $this->stringOrNull($value);
    }

    /**
     * @return list<string>
     */
    private function stringList(mixed $value): array
    {
        return is_array($value) ? array_values(array_filter($value, is_string(...))) : [];
    }
}
