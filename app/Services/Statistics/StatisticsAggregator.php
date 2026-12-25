<?php

declare(strict_types=1);

namespace App\Services\Statistics;

use App\Enums\HealthStatus;
use App\Models\EmbyActivity;
use App\Services\AiUsage\ModelPriceLookup;
use App\Settings\AppSettings;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Recomputes stat_rollups buckets from the durable event tables. Windows
 * are [from, to) hour-aligned; reruns overwrite the same buckets (put()),
 * so a failed run that never advances the watermark is safely re-covered.
 */
class StatisticsAggregator
{
    public const string WATERMARK_KEY = 'statistics.aggregate_watermark';

    /**
     * How far back a run looks for sessions and requests that changed after
     * their own bucket was written.
     */
    private const int LATE_CHANGE_DAYS = 30;

    /**
     * Emby stores play position as ticks of 100 nanoseconds; 1e7 ticks = 1s.
     */
    private const float EMBY_TICKS_PER_SECOND = 10_000_000.0;

    /**
     * Base-model normalization: strip a trailing dated variant suffix
     * (e.g. "-2025-09-23") so dated model ids collapse onto their catalog
     * row, matching AiUsageReporting.
     */
    private const string BASE_MODEL_EXPR = "regexp_replace(ai_usage_records.model, '-[0-9]{4}-[0-9]{2}-[0-9]{2}$', '')";

    /**
     * Per-row token total mirroring AiUsageReporting::TOKEN_SUM_EXPR (private
     * there): all five token columns, including cache read/write, so the
     * ai.tokens rollup matches the AI dashboard total. Columns are unqualified
     * because the tokens query has no join.
     */
    private const string TOKEN_SUM_EXPR = '
        prompt_tokens
        + completion_tokens
        + cache_read_input_tokens
        + cache_write_input_tokens
        + reasoning_tokens
    ';

    /**
     * Per-row cost expression reused from AiUsageReporting::costExpression()
     * (no scenario): snapshot rates preferred, catalog rates as fallback.
     */
    private const string COST_EXPR = '
        (
            ai_usage_records.prompt_tokens * COALESCE(ai_usage_records.input_per_mtok, ai_model_prices.input_per_mtok, 0)
            + ai_usage_records.completion_tokens * COALESCE(ai_usage_records.output_per_mtok, ai_model_prices.output_per_mtok, 0)
            + ai_usage_records.cache_read_input_tokens * COALESCE(ai_usage_records.cache_read_per_mtok, ai_model_prices.cache_read_per_mtok, 0)
            + ai_usage_records.cache_write_input_tokens * COALESCE(ai_usage_records.cache_write_per_mtok, ai_model_prices.cache_write_per_mtok, 0)
            + ai_usage_records.reasoning_tokens * '.ModelPriceLookup::REASONING_RATE_SQL.'
        ) / 1000000.0
    ';

    public function __construct(
        private readonly StatsRecorder $statsRecorder,
        private readonly AppSettings $appSettings,
    ) {}

    public function aggregate(?CarbonImmutable $from = null, ?CarbonImmutable $to = null): void
    {
        $to = ($to ?? CarbonImmutable::now('UTC'))->utc()->startOfHour();
        $usingWatermark = ! $from instanceof CarbonImmutable;
        $from = ($from ?? $this->watermark())->utc()->startOfHour();

        if ($from->greaterThanOrEqualTo($to)) {
            return;
        }

        // Both are counted in the bucket they started in but keep changing: a
        // session finishes, a request is approved. Pick the late ones up again.
        $this->aggregateWatch($usingWatermark ? $this->earliestLateChange('emby_activities', $from) : $from, $to);
        $this->aggregateLibraryAdded($from, $to);
        // In a transaction, so the statistics page never reads a bucket between
        // its old rows being dropped and the new ones being written.
        DB::transaction(function () use ($from, $to, $usingWatermark): void {
            $this->aggregateActions($usingWatermark ? $this->earliestLateChange('action_requests', $from) : $from, $to);
            $this->aggregateAgentDecisions($from, $to);
        });
        $this->aggregateAiUsage($from, $to);
        $this->aggregateServiceMetrics($from, $to);

        if ($usingWatermark) {
            $this->appSettings->set(self::WATERMARK_KEY, $to->toIso8601String());
        }
    }

    private function watermark(): CarbonImmutable
    {
        $raw = $this->appSettings->get(self::WATERMARK_KEY);

        return $raw !== null
            ? CarbonImmutable::parse((string) $raw)->utc()
            : CarbonImmutable::now('UTC')->subDay();
    }

    /**
     * The hour of the oldest row that was created before $from but changed
     * since, or $from when there is none.
     */
    private function earliestLateChange(string $table, CarbonImmutable $from): CarbonImmutable
    {
        $createdAt = DB::table($table)
            ->where('updated_at', '>=', $this->wallClock($from))
            ->where('created_at', '>=', $this->wallClock($from->subDays(self::LATE_CHANGE_DAYS)))
            ->where('created_at', '<', $this->wallClock($from))
            ->min('created_at');

        return $createdAt === null
            ? $from
            : CarbonImmutable::parse((string) $createdAt, config()->string('app.timezone'))->utc()->startOfHour();
    }

    private function aggregateWatch(CarbonImmutable $from, CarbonImmutable $to): void
    {
        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            $plays = DB::table('emby_activities')
                ->whereRaw(EmbyActivity::PLAY_SQL)
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, media_type, COUNT(*) AS count', $this->bucketBindings($period))
                ->groupBy('bucket', 'media_type')
                ->get();

            foreach ($plays as $play) {
                $this->statsRecorder->put(
                    'watch.plays',
                    $period,
                    $this->bucket($play->bucket),
                    ['media_type' => (string) $play->media_type],
                    (int) $play->count,
                );
            }

            $finishes = DB::table('emby_activities')
                ->where('action', 'finished')
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, media_type, COUNT(*) AS count', $this->bucketBindings($period))
                ->groupBy('bucket', 'media_type')
                ->get();

            foreach ($finishes as $finish) {
                $this->statsRecorder->put(
                    'watch.finishes',
                    $period,
                    $this->bucket($finish->bucket),
                    ['media_type' => (string) $finish->media_type],
                    (int) $finish->count,
                );
            }

            $seconds = DB::table('emby_activities')
                ->whereIn('action', ['stopped', 'finished'])
                ->whereNotNull('play_position')
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, emby_user_link_id, COUNT(*) AS count, SUM(play_position) / '.self::EMBY_TICKS_PER_SECOND.' AS seconds', $this->bucketBindings($period))
                ->groupBy('bucket', 'emby_user_link_id')
                ->get();

            foreach ($seconds as $second) {
                $this->statsRecorder->put(
                    'watch.seconds',
                    $period,
                    $this->bucket($second->bucket),
                    ['emby_user_link_id' => (int) $second->emby_user_link_id],
                    (int) $second->count,
                    (float) $second->seconds,
                );
            }

            $userPlays = DB::table('emby_activities')
                ->whereRaw(EmbyActivity::PLAY_SQL)
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, emby_user_link_id, COUNT(*) AS count', $this->bucketBindings($period))
                ->groupBy('bucket', 'emby_user_link_id')
                ->get();

            foreach ($userPlays as $userPlay) {
                $this->statsRecorder->put(
                    'watch.user_plays',
                    $period,
                    $this->bucket($userPlay->bucket),
                    ['emby_user_link_id' => (int) $userPlay->emby_user_link_id],
                    (int) $userPlay->count,
                );
            }
        }
    }

    /**
     * Drop the rows of every bucket about to be rewritten. A status is part of
     * the rollup key, so a row that changed status would otherwise stay counted
     * under the old one too. Buckets without any event left are kept: their
     * events were pruned, and the rollup is what remains of them.
     *
     * @param  Collection<int, stdClass>  $rows
     */
    private function forgetBuckets(string $metric, string $period, Collection $rows): void
    {
        $buckets = $rows
            ->map(fn (stdClass $row): string => $this->bucket($row->bucket)->toDateTimeString())
            ->unique()
            ->values()
            ->all();

        DB::table('stat_rollups')
            ->where('metric', $metric)
            ->where('period', $period)
            ->whereIn('bucket', $buckets)
            ->delete();
    }

    private function aggregateLibraryAdded(CarbonImmutable $from, CarbonImmutable $to): void
    {
        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            foreach (['movie' => 'indexed_movies', 'series' => 'indexed_series'] as $kind => $table) {
                $rows = DB::table($table)
                    ->whereNotNull('arr_added_at')
                    ->where('arr_added_at', '>=', $this->wallClock($lo))->where('arr_added_at', '<', $this->wallClock($hi))
                    ->selectRaw('date_trunc(?, arr_added_at AT TIME ZONE ?, ?) AS bucket, COUNT(*) AS count', $this->bucketBindings($period))
                    ->groupBy('bucket')
                    ->get();

                foreach ($rows as $row) {
                    $this->statsRecorder->put(
                        'library.added',
                        $period,
                        $this->bucket($row->bucket),
                        ['kind' => $kind],
                        (int) $row->count,
                    );
                }
            }
        }
    }

    private function aggregateActions(CarbonImmutable $from, CarbonImmutable $to): void
    {
        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            $rows = DB::table('action_requests')
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw("date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, status, type, COALESCE(origin, 'system') AS origin, COUNT(*) AS count", $this->bucketBindings($period))
                ->groupBy('bucket', 'status', 'type', 'origin')
                ->get();

            $this->forgetBuckets('actions.by_status', $period, $rows);

            foreach ($rows as $row) {
                $this->statsRecorder->put(
                    'actions.by_status',
                    $period,
                    $this->bucket($row->bucket),
                    ['status' => (string) $row->status, 'type' => (string) $row->type, 'origin' => (string) $row->origin],
                    (int) $row->count,
                );
            }
        }
    }

    private function aggregateAgentDecisions(CarbonImmutable $from, CarbonImmutable $to): void
    {
        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            $rows = DB::table('agent_decisions')
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket, status, service, COUNT(*) AS count, COALESCE(SUM(actions_count), 0) AS sum', $this->bucketBindings($period))
                ->groupBy('bucket', 'status', 'service')
                ->get();

            $this->forgetBuckets('agent.decisions', $period, $rows);

            foreach ($rows as $row) {
                $this->statsRecorder->put(
                    'agent.decisions',
                    $period,
                    $this->bucket($row->bucket),
                    ['status' => (string) $row->status, 'service' => (string) $row->service],
                    (int) $row->count,
                    (float) $row->sum,
                );
            }
        }
    }

    private function aggregateAiUsage(CarbonImmutable $from, CarbonImmutable $to): void
    {
        $baseModel = self::BASE_MODEL_EXPR;
        $cost = self::COST_EXPR;
        $tokenSum = self::TOKEN_SUM_EXPR;

        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            $usage = DB::table('ai_usage_records')
                ->leftJoin('ai_model_prices', function ($join) use ($baseModel): void {
                    $join->on('ai_usage_records.provider', '=', 'ai_model_prices.provider')
                        ->whereRaw($baseModel.' = ai_model_prices.model');
                })
                ->where('ai_usage_records.created_at', '>=', $this->wallClock($lo))->where('ai_usage_records.created_at', '<', $this->wallClock($hi))
                ->selectRaw("
                    date_trunc(?, ai_usage_records.created_at AT TIME ZONE ?, ?) AS bucket,
                    ai_usage_records.provider,
                    {$baseModel} AS base_model,
                    ai_usage_records.agent_class,
                    COUNT(*) AS count,
                    COALESCE(SUM({$cost}), 0) AS cost
                ", $this->bucketBindings($period))
                ->groupByRaw('bucket, ai_usage_records.provider, base_model, ai_usage_records.agent_class')
                ->get();

            foreach ($usage as $row) {
                $this->statsRecorder->put(
                    'ai.usage',
                    $period,
                    $this->bucket($row->bucket),
                    [
                        'provider' => (string) $row->provider,
                        'model' => (string) $row->base_model,
                        'agent_class' => (string) $row->agent_class,
                    ],
                    (int) $row->count,
                    (float) $row->cost,
                );
            }

            $tokens = DB::table('ai_usage_records')
                ->where('created_at', '>=', $this->wallClock($lo))->where('created_at', '<', $this->wallClock($hi))
                ->selectRaw("
                    date_trunc(?, created_at AT TIME ZONE ?, ?) AS bucket,
                    provider,
                    {$baseModel} AS base_model,
                    COUNT(*) AS count,
                    COALESCE(SUM({$tokenSum}), 0) AS sum
                ", $this->bucketBindings($period))
                ->groupByRaw('bucket, provider, base_model')
                ->get();

            foreach ($tokens as $token) {
                $this->statsRecorder->put(
                    'ai.tokens',
                    $period,
                    $this->bucket($token->bucket),
                    ['provider' => (string) $token->provider, 'model' => (string) $token->base_model],
                    (int) $token->count,
                    (float) $token->sum,
                );
            }
        }
    }

    private function aggregateServiceMetrics(CarbonImmutable $from, CarbonImmutable $to): void
    {
        $healthy = HealthStatus::Healthy->value;

        foreach (['hour', 'day'] as $period) {
            [$lo, $hi] = $this->periodSpan($from, $to, $period);

            $latency = DB::table('service_metrics')
                ->whereNotNull('latency_ms')
                ->where('recorded_at', '>=', $this->wallClock($lo))->where('recorded_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, recorded_at AT TIME ZONE ?, ?) AS bucket, service_connection_id, COUNT(*) AS count, SUM(latency_ms) AS sum, MIN(latency_ms) AS min, MAX(latency_ms) AS max', $this->bucketBindings($period))
                ->groupBy('bucket', 'service_connection_id')
                ->get();

            foreach ($latency as $row) {
                $this->statsRecorder->put(
                    'service.latency_ms',
                    $period,
                    $this->bucket($row->bucket),
                    ['service_connection_id' => (int) $row->service_connection_id],
                    (int) $row->count,
                    (float) $row->sum,
                    (float) $row->min,
                    (float) $row->max,
                );
            }

            $uptime = DB::table('service_metrics')
                ->where('recorded_at', '>=', $this->wallClock($lo))->where('recorded_at', '<', $this->wallClock($hi))
                ->selectRaw('date_trunc(?, recorded_at AT TIME ZONE ?, ?) AS bucket, service_connection_id, COUNT(*) AS count, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS sum', [...$this->bucketBindings($period), $healthy])
                ->groupBy('bucket', 'service_connection_id')
                ->get();

            foreach ($uptime as $row) {
                $this->statsRecorder->put(
                    'service.uptime_pct',
                    $period,
                    $this->bucket($row->bucket),
                    ['service_connection_id' => (int) $row->service_connection_id],
                    (int) $row->count,
                    (float) $row->sum,
                );
            }
        }
    }

    /**
     * Bindings for `date_trunc(?, <column> AT TIME ZONE ?, ?)`. The event
     * columns are zoneless timestamps holding the app-timezone wall clock
     * Eloquent writes, so each value is first read as an instant on that
     * timezone and then truncated on the UTC clock the rollup buckets use.
     *
     * @return array{string, string, string}
     */
    private function bucketBindings(string $period): array
    {
        return [$period, (string) config('app.timezone', 'UTC'), 'UTC'];
    }

    /**
     * A UTC window bound expressed on the app-timezone wall clock, so it
     * compares like for like against the zoneless event columns (the query
     * builder binds a date without converting its timezone).
     */
    private function wallClock(CarbonImmutable $instant): CarbonImmutable
    {
        return $instant->setTimezone((string) config('app.timezone', 'UTC'));
    }

    private function bucket(mixed $raw): CarbonImmutable
    {
        return CarbonImmutable::parse((string) $raw, 'UTC');
    }

    /**
     * Day-period recompute must cover whole days that intersect [from, to),
     * otherwise a mid-day run would overwrite the day bucket with a partial
     * count. Hour periods use the window as-is.
     *
     * @return array{CarbonImmutable, CarbonImmutable}
     */
    private function periodSpan(CarbonImmutable $from, CarbonImmutable $to, string $period): array
    {
        return $period === 'hour'
            ? [$from, $to]
            : [$from->startOfDay(), $to->subSecond()->endOfDay()->addSecond()];
    }
}
