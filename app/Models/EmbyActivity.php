<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Abilities;
use Carbon\CarbonImmutable;
use Database\Factories\EmbyActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $emby_user_link_id
 * @property string $media_type
 * @property string $media_title
 * @property string|null $series_title
 * @property string $emby_item_id
 * @property string|null $play_session_id
 * @property string $action
 * @property int|null $duration_ticks
 * @property int|null $play_position
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read EmbyUserLink $embyUserLink
 *
 * @method static EmbyActivityFactory factory($count = null, $state = [])
 * @method static Builder<static> newModelQuery()
 * @method static Builder<static> newQuery()
 * @method static Builder<static> query()
 * @method static Builder<static>|EmbyActivity whereAction($value)
 * @method static Builder<static>|EmbyActivity whereCreatedAt($value)
 * @method static Builder<static>|EmbyActivity whereDurationTicks($value)
 * @method static Builder<static>|EmbyActivity whereEmbyItemId($value)
 * @method static Builder<static>|EmbyActivity whereEmbyUserLinkId($value)
 * @method static Builder<static>|EmbyActivity whereId($value)
 * @method static Builder<static>|EmbyActivity whereMediaTitle($value)
 * @method static Builder<static>|EmbyActivity whereMediaType($value)
 * @method static Builder<static>|EmbyActivity wherePlayPosition($value)
 * @method static Builder<static>|EmbyActivity wherePlaySessionId($value)
 * @method static Builder<static>|EmbyActivity whereSeriesTitle($value)
 * @method static Builder<static>|EmbyActivity whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
#[Fillable(['emby_user_link_id', 'media_type', 'media_title', 'series_title', 'emby_item_id', 'play_session_id', 'action', 'duration_ticks', 'play_position'])]
class EmbyActivity extends Model
{
    /** @use HasFactory<EmbyActivityFactory> */
    use HasFactory;

    use MassPrunable;

    /**
     * Matches a row that is one play. A session keeps one row whose `action`
     * moves from played to stopped or finished, so `action = 'played'` alone
     * finds only the sessions still running. Marking an item as watched stores
     * a `sessionless:` row, which is not a play.
     */
    public const string PLAY_SQL = "(action IN ('played', 'stopped', 'finished') AND (play_session_id IS NULL OR play_session_id NOT LIKE 'sessionless:%'))";

    /**
     * @return BelongsTo<EmbyUserLink, $this>
     */
    public function embyUserLink(): BelongsTo
    {
        return $this->belongsTo(EmbyUserLink::class);
    }

    /**
     * Admins may change any row; everyone else (viewers included) only rows
     * recorded for their own linked Emby user. Load embyUserLink first.
     */
    public function playedStateEditableBy(User $user): bool
    {
        return $user->can(Abilities::ADMIN) || $this->embyUserLink->user_id === $user->id;
    }

    /**
     * Retention window from mediamanager.retention (0 disables pruning).
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        $days = (int) config('mediamanager.retention.emby_activities_days');

        return static::query()->when(
            $days > 0,
            fn (Builder $builder): Builder => $builder->where('created_at', '<', now()->subDays($days)),
            fn (Builder $builder): Builder => $builder->whereRaw('1 = 0'),
        );
    }
}
