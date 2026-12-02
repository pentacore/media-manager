<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\User;
use App\Services\AiUsage\Pricing\Data\RefreshReport;
use Carbon\CarbonImmutable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class AiPriceRefreshStateChanged implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public const string STATE_QUEUED = 'queued';

    public const string STATE_RUNNING = 'running';

    public const string STATE_SUCCEEDED = 'succeeded';

    public const string STATE_FAILED = 'failed';

    public CarbonImmutable $occurredAt;

    /**
     * @param  self::STATE_*  $state
     */
    public function __construct(
        public string $state,
        public ?User $triggeredBy = null,
        public ?string $summary = null,
        public ?string $error = null,
        public ?int $added = null,
        public ?int $total = null,
        public ?RefreshReport $report = null,
    ) {
        $this->occurredAt = Date::now();
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('admin.ai-prices');
    }

    public function broadcastAs(): string
    {
        return 'AiPriceRefreshStateChanged';
    }

    /**
     * @return array{state: 'queued'|'running'|'succeeded'|'failed', triggered_by: array{id: int, name: string}|null, summary: string|null, error: string|null, added: int|null, total: int|null, occurred_at: string|null, run_id: int|null, mode: string|null, final_result: 'succeeded'|'partial'|'failed'|null, models_dev_status: string|null, source_statuses?: array<string, string>, providers_requested: int|null, providers_succeeded: int|null, providers_failed: int|null, models_created: int|null, models_updated: int|null, models_unchanged: int|null, models_locked: int|null, models_rejected: int|null, models_tiered: int|null, fallback_providers: list<string>|null, error_message: string|null}
     */
    public function broadcastWith(): array
    {
        return [
            'state' => $this->state,
            'triggered_by' => $this->triggeredBy instanceof User ? [
                'id' => $this->triggeredBy->id,
                'name' => $this->triggeredBy->name,
            ] : null,
            'summary' => $this->summary,
            'error' => $this->error,
            'added' => $this->added,
            'total' => $this->total,
            'occurred_at' => $this->occurredAt->toISOString(),
            ...$this->report instanceof RefreshReport ? $this->report->toBroadcastArray() : $this->emptyReportPayload(),
        ];
    }

    /**
     * Null-valued report keys so the broadcast contract is stable whether or
     * not a {@see RefreshReport} was attached to the event.
     *
     * @return array{run_id: null, mode: null, final_result: null, models_dev_status: null, providers_requested: null, providers_succeeded: null, providers_failed: null, models_created: null, models_updated: null, models_unchanged: null, models_locked: null, models_rejected: null, models_tiered: null, fallback_providers: null, error_message: null}
     */
    private function emptyReportPayload(): array
    {
        return [
            'run_id' => null,
            'mode' => null,
            'final_result' => null,
            'models_dev_status' => null,
            'providers_requested' => null,
            'providers_succeeded' => null,
            'providers_failed' => null,
            'models_created' => null,
            'models_updated' => null,
            'models_unchanged' => null,
            'models_locked' => null,
            'models_rejected' => null,
            'models_tiered' => null,
            'fallback_providers' => null,
            'error_message' => null,
        ];
    }
}
