<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DashboardStatsUpdated implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public int $activeServices,
        public int $totalServices,
        public int $healthyServices,
        public int $recentWebhooks,
        public int $pendingActions,
        public int $recentActions,
        public int $failedActions,
    ) {}

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('dashboard');
    }

    public function broadcastAs(): string
    {
        return 'DashboardStatsUpdated';
    }

    /**
     * @return array{activeServices: int, totalServices: int, healthyServices: int, recentWebhooks: int, pendingActions: int, recentActions: int, failedActions: int, updatedAt: string|null}
     */
    public function broadcastWith(): array
    {
        return [
            'activeServices' => $this->activeServices,
            'totalServices' => $this->totalServices,
            'healthyServices' => $this->healthyServices,
            'recentWebhooks' => $this->recentWebhooks,
            'pendingActions' => $this->pendingActions,
            'recentActions' => $this->recentActions,
            'failedActions' => $this->failedActions,
            'updatedAt' => now()->toISOString(),
        ];
    }
}
