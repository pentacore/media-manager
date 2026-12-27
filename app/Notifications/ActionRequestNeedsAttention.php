<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Models\NotificationDestination;
use App\Models\User;
use App\Services\Notifications\PreferenceResolver;
use App\Services\Notifications\PushMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\Attributes\Timeout;

/**
 * Fired when an action request starts waiting on a person: it needs approval
 * (warning) or it failed (error). Queued, so slow delivery never holds up the
 * code that created or ran the action.
 */
#[Timeout(120)]
class ActionRequestNeedsAttention extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly bool $failed,
        public readonly string $service,
        public readonly string $title,
        public readonly string $message,
        /** The request the links open; null when the alert covers several. */
        public readonly ?int $actionRequestId = null,
    ) {}

    public static function fromActionRequest(ActionRequest $actionRequest): self
    {
        $failed = $actionRequest->status === ActionRequestStatus::Failed;
        // Only the short reason code: the failure message can carry
        // server-internal detail that must not reach a push service.
        $reason = $failed ? ($actionRequest->result['reason'] ?? null) : null;

        return new self(
            failed: $failed,
            service: $actionRequest->target_service,
            title: $failed ? 'Action failed' : 'Action needs approval',
            message: is_string($reason) && $reason !== ''
                ? sprintf('%s (%s)', $actionRequest->displayTitle(), str_replace('_', ' ', $reason))
                : $actionRequest->displayTitle(),
            actionRequestId: $actionRequest->id,
        );
    }

    /**
     * Stands in for the rest of a burst, once enough single alerts went out.
     */
    public static function severalMore(ActionRequestStatus $actionRequestStatus): self
    {
        $failed = $actionRequestStatus === ActionRequestStatus::Failed;

        return new self(
            failed: $failed,
            service: 'system',
            title: $failed ? 'More actions failed' : 'More actions need approval',
            message: 'Several arrived within a few minutes. Open the Action Queue to see them all.',
        );
    }

    /**
     * @return array<int, string>
     */
    public function via(NotificationDestination|User $notifiable): array
    {
        return resolve(PreferenceResolver::class)
            ->channelsFor($notifiable, self::class, $this->severityKey());
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'service' => $this->service,
            'title' => $this->title,
            'message' => $this->message,
            'link' => $this->actionQueueUrl(absolute: false),
            'action_request_id' => $this->actionRequestId,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }

    public function toPush(object $notifiable): PushMessage
    {
        return new PushMessage(
            severity: $this->severityKey(),
            title: $this->title,
            body: $this->message,
            url: $this->actionQueueUrl(absolute: true),
        );
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(sprintf('[%s] %s', config('app.name'), $this->title))
            ->line($this->message)
            ->action('Open Action Queue', $this->actionQueueUrl(absolute: true));
    }

    /**
     * @return 'warning'|'error'
     */
    public function severityKey(): string
    {
        return $this->failed ? 'error' : 'warning';
    }

    private function actionQueueUrl(bool $absolute): string
    {
        $parameters = $this->actionRequestId !== null ? ['request' => $this->actionRequestId] : [];

        return route('actions.requests.index', $parameters, $absolute);
    }
}
