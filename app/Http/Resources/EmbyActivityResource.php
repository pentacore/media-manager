<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\EmbyActivity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;
use Pentacore\Typefinder\Attributes\TypefinderResource;

/**
 * @mixin EmbyActivity
 */
#[TypefinderResource(shape: [
    'id' => 'number',
    'media_type' => 'string | null',
    'media_title' => 'string | null',
    'series_title' => 'string | null',
    'action' => 'string | null',
    'play_position' => 'number | null',
    'duration_ticks' => 'number | null',
    'emby_username?' => 'string | null',
    'created_at' => 'string | null',
    'updated_at' => 'string | null',
    'can_toggle_played' => 'boolean',
])]
class EmbyActivityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'media_type' => $this->media_type,
            'media_title' => $this->media_title,
            'series_title' => $this->series_title,
            'action' => $this->action,
            'play_position' => $this->play_position,
            'duration_ticks' => $this->duration_ticks,
            'emby_username' => $this->whenLoaded('embyUserLink', fn () => $this->embyUserLink->emby_username),
            'created_at' => $this->created_at?->toISOString(),
            // Watch history orders live updates of a row by it (progress
            // changes the row), as the EmbyPlaybackUpdated payload does.
            'updated_at' => $this->updated_at?->toISOString(),
            'can_toggle_played' => $this->relationLoaded('embyUserLink')
                && $request->user() !== null
                && $this->playedStateEditableBy($request->user()),
        ];
    }
}
