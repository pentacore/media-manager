<?php

declare(strict_types=1);

namespace App\Services\Actions;

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Notifications\StaleActionRequestsReminder;
use App\Services\Notifications\AdminNotifier;
use Carbon\CarbonImmutable;

/**
 * Sends admins one digest of the action requests that have waited too long.
 * Pending requests stay in it until someone decides on them. Failed ones
 * cannot be dismissed from the Action Queue, so they drop out after
 * $failedDays instead of coming back every day.
 */
final readonly class StaleActionRequestReminder
{
    public function __construct(private AdminNotifier $adminNotifier) {}

    /**
     * @return int the number of stale requests the digest covers
     */
    public function send(int $hours, int $failedDays): int
    {
        $now = CarbonImmutable::now();
        $cutoff = $now->subHours($hours);

        $pending = ActionRequest::query()
            ->where('status', ActionRequestStatus::Pending)
            ->where('created_at', '<=', $cutoff);

        $failed = ActionRequest::query()
            ->where('status', ActionRequestStatus::Failed)
            ->whereBetween('updated_at', [$now->subDays($failedDays), $cutoff]);

        $pendingCount = $pending->count();
        $failedCount = $failed->count();
        $oldest = $pending->oldest()->first() ?? $failed->oldest('updated_at')->first();

        if (! $oldest instanceof ActionRequest) {
            return 0;
        }

        $this->adminNotifier->send(new StaleActionRequestsReminder(
            pendingCount: $pendingCount,
            failedCount: $failedCount,
            oldestId: $oldest->id,
            oldestTitle: $oldest->displayTitle(),
            oldestSince: ($oldest->isPending() ? $oldest->created_at : $oldest->updated_at) ?? $now,
        ));

        return $pendingCount + $failedCount;
    }
}
