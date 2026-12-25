<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BazarrServiceRole;
use App\Enums\HealthStatus;
use App\Enums\ServiceType;
use App\Enums\WhisparrVersion;
use App\Observers\ServiceConnectionObserver;
use Carbon\CarbonImmutable;
use Database\Factories\ServiceConnectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;
use Override;

/**
 * @property int $id
 * @property ServiceType $type
 * @property string $name
 * @property string $url
 * @property string|null $external_url
 * @property string $api_key
 * @property string $webhook_token
 * @property bool $is_active
 * @property CarbonImmutable|null $last_seen_at
 * @property string|null $version
 * @property array<array-key, mixed>|null $settings
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property HealthStatus|null $health_status
 * @property string|null $latest_version
 * @property-read Collection<int, ActivityLog> $activityLogs
 * @property-read int|null $activity_logs_count
 * @property-read Collection<int, WebhookEvent> $webhookEvents
 * @property-read int|null $webhook_events_count
 * @property-read Collection<int, BazarrServiceLink> $bazarrServiceLinks
 * @property-read int|null $bazarr_service_links_count
 * @property-read Collection<int, BazarrServiceLink> $incomingBazarrServiceLinks
 * @property-read int|null $incoming_bazarr_service_links_count
 * @property-read Collection<int, SubtitleCase> $bazarrSubtitleCases
 * @property-read int|null $bazarr_subtitle_cases_count
 * @property-read Collection<int, SubtitleCase> $managedSubtitleCases
 * @property-read int|null $managed_subtitle_cases_count
 *
 * @method static ServiceConnectionFactory factory($count = null, $state = [])
 * @method static Builder<static> newModelQuery()
 * @method static Builder<static> newQuery()
 * @method static Builder<static> query()
 * @method static Builder<static>|ServiceConnection whereApiKey($value)
 * @method static Builder<static>|ServiceConnection whereCreatedAt($value)
 * @method static Builder<static>|ServiceConnection whereHealthStatus($value)
 * @method static Builder<static>|ServiceConnection whereId($value)
 * @method static Builder<static>|ServiceConnection whereIsActive($value)
 * @method static Builder<static>|ServiceConnection whereLastSeenAt($value)
 * @method static Builder<static>|ServiceConnection whereLatestVersion($value)
 * @method static Builder<static>|ServiceConnection whereName($value)
 * @method static Builder<static>|ServiceConnection whereSettings($value)
 * @method static Builder<static>|ServiceConnection whereType($value)
 * @method static Builder<static>|ServiceConnection whereUpdatedAt($value)
 * @method static Builder<static>|ServiceConnection whereUrl($value)
 * @method static Builder<static>|ServiceConnection whereVersion($value)
 * @method static Builder<static>|ServiceConnection whereWebhookToken($value)
 *
 * @mixin \Eloquent
 */
#[ObservedBy(ServiceConnectionObserver::class)]
#[Fillable(['type', 'name', 'url', 'external_url', 'api_key', 'webhook_token', 'is_active', 'version', 'latest_version', 'health_status', 'health_message', 'last_seen_at', 'settings'])]
class ServiceConnection extends Model
{
    /** @use HasFactory<ServiceConnectionFactory> */
    use HasFactory;

    public const int DEFAULT_SUBTITLE_AUDIT_SEARCH_SLOTS = 2;

    public const int MIN_SUBTITLE_AUDIT_SEARCH_SLOTS = 1;

    public const int MAX_SUBTITLE_AUDIT_SEARCH_SLOTS = 10;

    /**
     * @return array<string, string>
     */
    #[Override]
    protected function casts(): array
    {
        return [
            'type' => ServiceType::class,
            'health_status' => HealthStatus::class,
            'api_key' => 'encrypted',
            'webhook_token' => 'encrypted',
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
            'settings' => 'array',
        ];
    }

    /**
     * @return HasMany<WebhookEvent, $this>
     */
    public function webhookEvents(): HasMany
    {
        return $this->hasMany(WebhookEvent::class);
    }

    /**
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * @return HasMany<BazarrServiceLink, $this>
     */
    public function bazarrServiceLinks(): HasMany
    {
        return $this->hasMany(BazarrServiceLink::class, 'bazarr_connection_id');
    }

    /**
     * @return HasMany<BazarrServiceLink, $this>
     */
    public function incomingBazarrServiceLinks(): HasMany
    {
        return $this->hasMany(BazarrServiceLink::class, 'related_connection_id');
    }

    /**
     * @return HasMany<SubtitleCase, $this>
     */
    public function bazarrSubtitleCases(): HasMany
    {
        return $this->hasMany(SubtitleCase::class, 'bazarr_connection_id');
    }

    /**
     * @return HasMany<SubtitleCase, $this>
     */
    public function managedSubtitleCases(): HasMany
    {
        return $this->hasMany(SubtitleCase::class, 'service_connection_id');
    }

    public function mappedConnection(BazarrServiceRole $bazarrServiceRole): ?self
    {
        return $this->bazarrServiceLinks()
            ->where('role', $bazarrServiceRole->value)
            ->with('relatedConnection')
            ->first()?->relatedConnection;
    }

    /**
     * Whether the latest known stable release is newer than the installed one.
     * A nightly or beta build can be ahead of it, which is not an update.
     */
    public function updateAvailable(): bool
    {
        return $this->version !== null
            && $this->latest_version !== null
            && version_compare(ltrim($this->latest_version, 'v'), ltrim($this->version, 'v'), '>');
    }

    /**
     * Deterministically ordered so multiple active same-type connections
     * always resolve to the same instance instead of whatever the database
     * returns first. Destructive action executors should prefer
     * {@see resolvePinned()} with their request payload.
     *
     * @throws ModelNotFoundException
     */
    public static function resolveActive(ServiceType $serviceType): self
    {
        return self::activeOfType($serviceType)->firstOrFail();
    }

    /**
     * The connection {@see resolveActive()} would return, or null when none
     * is active — for callers where "not configured" is an ordinary state
     * (a page, a badge, a command) rather than an error.
     */
    public static function findActive(ServiceType $serviceType): ?self
    {
        return self::activeOfType($serviceType)->first();
    }

    /**
     * @return Builder<self>
     */
    private static function activeOfType(ServiceType $serviceType): Builder
    {
        return self::query()->where('type', $serviceType)->where('is_active', true)->orderBy('id');
    }

    /**
     * Resolve the connection an action should run against, honoring the
     * `service_connection_id` the orchestrator stamped into the payload from
     * the originating webhook. Media IDs overlap across same-type instances,
     * so re-resolving "the active one" could act on a different server than
     * the one that emitted the event. A pinned-but-deleted or
     * pinned-but-deactivated connection aborts; a pinned connection of a
     * different type (cross-service action, e.g. a sonarr event triggering
     * an emby scan) falls back to resolveActive().
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws ModelNotFoundException
     */
    public static function resolvePinned(array $payload, ServiceType $serviceType): self
    {
        $connectionId = (int) ($payload['service_connection_id'] ?? 0);

        if ($connectionId > 0) {
            $connection = self::findPinnedConnection($connectionId);

            if ($connection->type === $serviceType) {
                self::assertPinnedConnectionActive($connection);

                return $connection;
            }
        }

        return self::resolveActive($serviceType);
    }

    /**
     * Strict variant of {@see resolvePinned()} for action types that must
     * never silently redirect to a different instance than the one named in
     * the payload: monitor_episodes/monitor_season/search_media/grab_release act on ids
     * (episode/release guids) that are meaningless against the wrong
     * instance, unlike monitor_series/monitor_movie's cross-service
     * resolveActive() fallback, which exists for actions that can
     * legitimately run against "the active one" when no pin was stamped.
     * A missing pin, a deleted or deactivated pinned connection, or a pin
     * naming a connection of a different service type are all a hard abort.
     *
     * @param  array<string, mixed>  $payload
     *
     * @throws ModelNotFoundException|InvalidArgumentException
     */
    public static function resolvePinnedStrict(array $payload, ServiceType $serviceType): self
    {
        $connectionId = (int) ($payload['service_connection_id'] ?? 0);

        throw_if($connectionId <= 0, InvalidArgumentException::class, sprintf('The action is not pinned to a %s connection.', $serviceType->label()));

        $serviceConnection = self::findPinnedConnection($connectionId);

        throw_if($serviceConnection->type !== $serviceType, InvalidArgumentException::class, sprintf('The action is not pinned to a %s connection.', $serviceType->label()));

        self::assertPinnedConnectionActive($serviceConnection);

        return $serviceConnection;
    }

    /**
     * @throws ModelNotFoundException
     */
    private static function findPinnedConnection(int $connectionId): self
    {
        $connection = self::query()->find($connectionId);

        if ($connection === null) {
            // Note: deliberately not chaining ->setModel() — it overwrites
            // this message with a generic "No query results for model [...]"
            // string, and nothing reads getModel()/getIds() on it.
            throw new ModelNotFoundException(sprintf(
                'Service connection %d pinned to this action no longer exists; aborting instead of acting on a different instance.',
                $connectionId,
            ));
        }

        return $connection;
    }

    /**
     * An admin deactivated this instance after the action was queued (or
     * approved): never act on it, and never silently redirect the action to
     * another instance either.
     *
     * @throws ModelNotFoundException
     */
    private static function assertPinnedConnectionActive(self $connection): void
    {
        if (! $connection->is_active) {
            // Note: deliberately not chaining ->setModel() here — it
            // overwrites the constructor message with a generic "No query
            // results for model [...]" string, and nothing in this codebase
            // reads getModel()/getIds() on this exception.
            throw new ModelNotFoundException(sprintf(
                'Service connection %d pinned to this action was deactivated; aborting instead of acting on a server an admin disabled.',
                $connection->id,
            ));
        }
    }

    /**
     * The configured Whisparr API generation for this connection. Defaults to
     * v3 (movie-based) when unset or invalid.
     */
    public function whisparrVersion(): WhisparrVersion
    {
        $value = $this->settings['whisparr_version'] ?? null;

        return is_string($value)
            ? (WhisparrVersion::tryFrom($value) ?? WhisparrVersion::V3)
            : WhisparrVersion::V3;
    }

    /**
     * How many subtitle audit release searches may run against this Sonarr
     * connection at once (settings.subtitle_audit.search_slots), clamped to
     * 1..10; 2 when unset or not an integer.
     */
    public function subtitleAuditSearchSlots(): int
    {
        $subtitleAudit = $this->settings['subtitle_audit'] ?? null;
        $slots = is_array($subtitleAudit) ? ($subtitleAudit['search_slots'] ?? null) : null;

        return is_int($slots)
            ? clamp($slots, self::MIN_SUBTITLE_AUDIT_SEARCH_SLOTS, self::MAX_SUBTITLE_AUDIT_SEARCH_SLOTS)
            : self::DEFAULT_SUBTITLE_AUDIT_SEARCH_SLOTS;
    }

    /**
     * URL for user-facing "open in service" links. Prefers the admin-set
     * external URL (reachable from the user's browser) and falls back to
     * the internal `url`. API clients and health checks must keep using
     * `url` directly.
     */
    public function linkUrl(): string
    {
        return rtrim($this->external_url ?? $this->url, '/');
    }
}
