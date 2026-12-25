<?php

declare(strict_types=1);

namespace App\Ai\Tools\Emby;

use App\Ai\Risk;
use App\Ai\Tools\BaseTool;
use App\Models\EmbyActivity;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Laravel\Ai\Tools\Request;
use Stringable;

class WatchHistoryTool extends BaseTool
{
    public function description(): Stringable|string
    {
        return 'Get recent Emby watch history within the look-back window, one entry per play session. `action` is played (still playing), stopped (not finished) or finished.';
    }

    public function risk(): Risk
    {
        return Risk::Read;
    }

    /**
     * @return array{entries: array<int, array<string, mixed>>}
     */
    protected function execute(Request $request): array
    {
        $args = $request->toArray();
        $sinceDays = clamp((int) ($args['since_days'] ?? 30), 1, 365);
        $limit = clamp((int) ($args['limit'] ?? 50), 1, 100);

        $entries = EmbyActivity::with('embyUserLink:id,emby_username')
            ->whereRaw(EmbyActivity::PLAY_SQL)
            ->where('created_at', '>=', now()->subDays($sinceDays))
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (EmbyActivity $embyActivity): array => [
                'id' => $embyActivity->id,
                'media_type' => $embyActivity->media_type,
                'media_title' => $embyActivity->media_title,
                'action' => $embyActivity->action,
                'series_title' => $embyActivity->series_title,
                'emby_username' => $embyActivity->embyUserLink->emby_username,
                'created_at' => $embyActivity->created_at?->toISOString(),
            ])->all();

        return ['entries' => $entries];
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'since_days' => $schema->integer()
                ->description('Look-back window in days (1-365, default 30). Pass null for default.')
                ->required()
                ->nullable(),
            'limit' => $schema->integer()
                ->description('Max rows to return (1-100, default 50). Pass null for default.')
                ->required()
                ->nullable(),
        ];
    }
}
