<?php

declare(strict_types=1);

namespace App\Services\Actions;

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Notifications\ActionRequestNeedsAttention;
use App\Services\Notifications\AdminNotifier;
use Exception;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Alerts admins when an action request starts waiting on a person: created
 * Pending, or turned Failed. ActionRequestObserver calls it for Eloquent
 * saves; conditional query-builder transitions to Failed bypass observers and
 * call failed() themselves.
 *
 * A failing alert is reported, never thrown: callers still have work to do
 * after it (queue the job, broadcast the change).
 */
final readonly class ActionRequestAlerter
{
    /** Alerts of one kind sent one by one before the rest collapse into one. */
    private const int BURST_LIMIT = 5;

    private const int BURST_WINDOW_SECONDS = 300;

    public function __construct(private AdminNotifier $adminNotifier) {}

    public function created(ActionRequest $actionRequest): void
    {
        if ($actionRequest->status !== ActionRequestStatus::Pending || $this->announcedElsewhere($actionRequest)) {
            return;
        }

        $this->alert($actionRequest);
    }

    public function failed(ActionRequest $actionRequest): void
    {
        $this->alert($actionRequest);
    }

    /**
     * The decision agent sends one DecisionAgentActed per run (with its own
     * on/off setting), and the automatic subtitle checks report the
     * replacements they request through MediaReplacementStatusChanged or the
     * chat card.
     */
    private function announcedElsewhere(ActionRequest $actionRequest): bool
    {
        return $actionRequest->origin === 'agent' || isset($actionRequest->payload['auto_check_key']);
    }

    /**
     * A bulk action or a service outage can put dozens of requests in the
     * Action Queue at once. The first few alert one by one, the next sends a
     * single "several more" alert, and the rest of the window stays quiet.
     */
    private function alert(ActionRequest $actionRequest): void
    {
        try {
            $recentAlerts = RateLimiter::hit(
                sprintf('action-request-alert:%s', $actionRequest->status->value),
                self::BURST_WINDOW_SECONDS,
            );

            if ($recentAlerts > self::BURST_LIMIT + 1) {
                return;
            }

            $this->adminNotifier->send($recentAlerts > self::BURST_LIMIT
                ? ActionRequestNeedsAttention::severalMore($actionRequest->status)
                : ActionRequestNeedsAttention::fromActionRequest($actionRequest));
        } catch (Exception $exception) {
            report($exception);
        }
    }
}
