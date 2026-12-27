<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\NotificationDestination;
use App\Models\User;
use App\Services\Notifications\PreferenceResolver;
use App\Services\Notifications\PushMessage;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Support\Str;

/**
 * Daily digest of the action requests nobody has dealt with yet.
 */
#[Timeout(120)]
class StaleActionRequestsReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $pendingCount,
        public readonly int $failedCount,
        public readonly int $oldestId,
        public readonly string $oldestTitle,
        public readonly CarbonImmutable $oldestSince,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(NotificationDestination|User $notifiable): array
    {
        return resolve(PreferenceResolver::class)
            ->channelsFor($notifiable, self::class, 'warning');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'service' => 'system',
            'title' => $this->title(),
            'message' => $this->message(),
            'link' => $this->actionQueueUrl(absolute: false),
            'pending_count' => $this->pendingCount,
            'failed_count' => $this->failedCount,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }

    public function toPush(object $notifiable): PushMessage
    {
        return new PushMessage(
            severity: 'warning',
            title: $this->title(),
            body: $this->message(),
            url: $this->actionQueueUrl(absolute: true),
        );
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(sprintf('[%s] %s', config('app.name'), $this->title()))
            ->line($this->message())
            ->action('Open Action Queue', $this->actionQueueUrl(absolute: true));
    }

    private function title(): string
    {
        $total = $this->pendingCount + $this->failedCount;

        return sprintf('%d old %s in the Action Queue', $total, Str::plural('action', $total));
    }

    private function message(): string
    {
        $counts = array_filter([
            $this->pendingCount > 0 ? sprintf('%d waiting for approval', $this->pendingCount) : null,
            $this->failedCount > 0 ? sprintf('%d failed', $this->failedCount) : null,
        ]);

        return sprintf('%s. Oldest: %s (%s).', implode(', ', $counts), $this->oldestTitle, $this->oldestSince->diffForHumans());
    }

    /**
     * The Action Queue, opened on the request when the digest covers exactly
     * one, else the bare queue.
     */
    private function actionQueueUrl(bool $absolute): string
    {
        $parameters = $this->pendingCount + $this->failedCount === 1 ? ['request' => $this->oldestId] : [];

        return route('actions.requests.index', $parameters, $absolute);
    }
}
