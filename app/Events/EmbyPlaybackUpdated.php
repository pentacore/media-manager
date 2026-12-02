<?php

declare(strict_types=1);

namespace App\Events;

use App\Broadcasting\LiveChannels;
use App\Models\EmbyActivity;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmbyPlaybackUpdated implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public EmbyActivity $embyActivity) {}

    public function broadcastOn(): PrivateChannel
    {
        return LiveChannels::embyActivity();
    }

    public function broadcastAs(): string
    {
        return 'EmbyPlaybackUpdated';
    }

    /**
     * `user_id` is the app user who owns the row's Emby link (a required
     * relation). The channel is shared by every signed-in user, so the payload
     * cannot say whether the reader may toggle the played state; Watch
     * History derives it from `user_id` with the same rule as
     * EmbyActivity::playedStateEditableBy(), and the server re-checks.
     *
     * @return array{id: int, emby_user_link_id: int, user_id: int, media_type: string, media_title: string, series_title: string|null, action: string, play_position: int|null, duration_ticks: int|null, emby_username: string, created_at: string|null, updated_at: string|null}
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->embyActivity->id,
            'emby_user_link_id' => $this->embyActivity->emby_user_link_id,
            'user_id' => $this->embyActivity->embyUserLink->user_id,
            'media_type' => $this->embyActivity->media_type,
            'media_title' => $this->embyActivity->media_title,
            'series_title' => $this->embyActivity->series_title,
            'action' => $this->embyActivity->action,
            'play_position' => $this->embyActivity->play_position,
            'duration_ticks' => $this->embyActivity->duration_ticks,
            'emby_username' => $this->embyActivity->embyUserLink->emby_username,
            'created_at' => $this->embyActivity->created_at?->toISOString(),
            'updated_at' => $this->embyActivity->updated_at?->toISOString(),
        ];
    }
}
