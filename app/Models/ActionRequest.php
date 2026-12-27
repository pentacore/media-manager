<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ActionRequestStatus;
use App\Observers\ActionRequestObserver;
use App\Observers\ActionRequestStatusVersionObserver;
use Carbon\CarbonImmutable;
use Database\Factories\ActionRequestFactory;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Override;

/**
 * @property int $id
 * @property int|null $webhook_event_id
 * @property string $type
 * @property 'system'|'chat'|'agent'|'manual' $origin
 * @property string|null $title
 * @property string|null $description
 * @property list<array{label: string, value: string}>|null $details
 * @property bool $description_verified
 * @property string $source_service
 * @property string $target_service
 * @property ActionRequestStatus $status
 * @property int $status_version
 * @property bool $requires_approval
 * @property int|null $approved_by
 * @property array<array-key, mixed> $payload
 * @property array<array-key, mixed>|null $result
 * @property array<string, mixed>|null $second_opinion
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read User|null $approvedByUser
 * @property-read WebhookEvent|null $webhookEvent
 * @property-read MediaReplacementAttempt|null $mediaReplacementAttempt
 *
 * @method static ActionRequestFactory factory($count = null, $state = [])
 * @method static Builder<static> newModelQuery()
 * @method static Builder<static> newQuery()
 * @method static Builder<static> query()
 * @method static Builder<static>|ActionRequest whereApprovedBy($value)
 * @method static Builder<static>|ActionRequest whereCreatedAt($value)
 * @method static Builder<static>|ActionRequest whereDescription($value)
 * @method static Builder<static>|ActionRequest whereDescriptionVerified($value)
 * @method static Builder<static>|ActionRequest whereDetails($value)
 * @method static Builder<static>|ActionRequest whereId($value)
 * @method static Builder<static>|ActionRequest whereOrigin($value)
 * @method static Builder<static>|ActionRequest wherePayload($value)
 * @method static Builder<static>|ActionRequest whereRequiresApproval($value)
 * @method static Builder<static>|ActionRequest whereResult($value)
 * @method static Builder<static>|ActionRequest whereSecondOpinion($value)
 * @method static Builder<static>|ActionRequest whereSourceService($value)
 * @method static Builder<static>|ActionRequest whereStatus($value)
 * @method static Builder<static>|ActionRequest whereStatusVersion($value)
 * @method static Builder<static>|ActionRequest whereTargetService($value)
 * @method static Builder<static>|ActionRequest whereTitle($value)
 * @method static Builder<static>|ActionRequest whereType($value)
 * @method static Builder<static>|ActionRequest whereUpdatedAt($value)
 * @method static Builder<static>|ActionRequest whereWebhookEventId($value)
 *
 * @mixin \Eloquent
 */
#[ObservedBy([ActionRequestObserver::class, ActionRequestStatusVersionObserver::class])]
#[Fillable(['webhook_event_id', 'type', 'origin', 'title', 'description', 'details', 'description_verified', 'source_service', 'target_service', 'status', 'requires_approval', 'approved_by', 'payload', 'result', 'second_opinion'])]
class ActionRequest extends Model
{
    /** @use HasFactory<ActionRequestFactory> */
    use HasFactory;

    use MassPrunable;

    /** The sequence status_version is taken from. */
    public const string STATUS_VERSION_SEQUENCE = 'action_request_status_versions';

    /**
     * Set on the request ActionOrchestrator::dispatchFromAgent() just
     * created: true when the second opinion is what put it on hold, because
     * approval was not otherwise required. Transient: never persisted, so a
     * re-read model says false.
     */
    public bool $heldBySecondOpinion = false;

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'status' => ActionRequestStatus::class,
            'status_version' => 'integer',
            'requires_approval' => 'boolean',
            'payload' => 'array',
            'result' => 'array',
            'second_opinion' => 'array',
            'details' => 'array',
            'description_verified' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<WebhookEvent, $this>
     */
    public function webhookEvent(): BelongsTo
    {
        return $this->belongsTo(WebhookEvent::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return HasOne<MediaReplacementAttempt, $this>
     */
    public function mediaReplacementAttempt(): HasOne
    {
        return $this->hasOne(MediaReplacementAttempt::class);
    }

    /**
     * The next status version, for a model save. ActionRequestStatusVersionObserver
     * takes one for every create and every saved status change; those savers
     * hold the row lock (the reviewer, the retry) or are the row's only writer
     * at that point, so the number is never lower than the row's.
     */
    public static function nextStatusVersion(): int
    {
        $row = DB::selectOne(sprintf("select nextval('%s') as version", self::STATUS_VERSION_SEQUENCE));

        return (int) $row->version;
    }

    /**
     * The next status version, for a query-builder update that changes
     * `status`: it skips the observer, so it sets
     * `'status_version' => ActionRequest::statusVersionExpression()` in the same
     * array (ActionRequestStatusVersionArchTest). The number is taken by the
     * UPDATE itself, after it holds the row: a writer that waited on another's
     * row lock re-evaluates its SET list against the committed row (Postgres
     * EvalPlanQual, READ COMMITTED), so it can never write a number lower than
     * the one the other writer just committed. A number taken in PHP before
     * the UPDATE could.
     */
    public static function statusVersionExpression(): Expression
    {
        return DB::raw(sprintf("nextval('%s')", self::STATUS_VERSION_SEQUENCE));
    }

    /**
     * The title for alerts. Rows from before descriptions existed have none,
     * so they fall back to the action type.
     */
    public function displayTitle(): string
    {
        return $this->title ?? Str::headline($this->type);
    }

    public function isPending(): bool
    {
        return $this->status === ActionRequestStatus::Pending;
    }

    public function isTerminal(): bool
    {
        return $this->status->isTerminal();
    }

    /**
     * Terminal requests past the retention window. A request is kept while a
     * subtitle case, attempt or upload still points at it (those FKs null out
     * on delete and the case would lose its history) and while it has a media
     * replacement attempt (that FK cascades; the attempt is pruned on its own
     * window first).
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        $days = (int) config('mediamanager.retention.action_requests_days');

        return static::query()->when(
            $days > 0,
            fn (Builder $builder): Builder => $builder
                ->whereIn('status', ActionRequestStatus::terminal())
                ->where('updated_at', '<', now()->subDays($days))
                ->whereDoesntHave('mediaReplacementAttempt')
                ->whereNotExists(fn (QueryBuilder $query): QueryBuilder => $query
                    ->selectRaw('1')
                    ->from('subtitle_cases')
                    ->whereColumn('subtitle_cases.download_action_request_id', 'action_requests.id')
                    ->orWhereColumn('subtitle_cases.replacement_action_request_id', 'action_requests.id'))
                ->whereNotExists(fn (QueryBuilder $query): QueryBuilder => $query
                    ->selectRaw('1')
                    ->from('subtitle_case_attempts')
                    ->whereColumn('subtitle_case_attempts.action_request_id', 'action_requests.id'))
                ->whereNotExists(fn (QueryBuilder $query): QueryBuilder => $query
                    ->selectRaw('1')
                    ->from('subtitle_uploads')
                    ->whereColumn('subtitle_uploads.action_request_id', 'action_requests.id')),
            fn (Builder $builder): Builder => $builder->whereRaw('1 = 0'),
        );
    }
}
