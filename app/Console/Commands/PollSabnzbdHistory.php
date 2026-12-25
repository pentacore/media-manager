<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ServiceType;
use App\Events\SabnzbdDownloadFinished;
use App\Models\ActivityLog;
use App\Models\ServiceConnection;
use App\Services\Sabnzbd\SabnzbdClient;
use App\Services\ServiceClientFactory;
use App\Support\UrlQueryRedactor;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Throwable;

#[Description('Poll SABnzbd history for completed/failed downloads and log them.')]
#[Signature('sabnzbd:poll-history')]
class PollSabnzbdHistory extends Command
{
    private const int PAGE_SIZE = 100;

    /** Bounds one sweep of a history that was never read before. */
    private const int MAX_SLOTS = 5000;

    public function handle(ServiceClientFactory $serviceClientFactory): int
    {
        $connections = ServiceConnection::query()
            ->where('type', ServiceType::SABnzbd)
            ->where('is_active', true)
            ->get();

        foreach ($connections as $connection) {
            $this->pollConnection($connection, $serviceClientFactory);
        }

        return self::SUCCESS;
    }

    private function pollConnection(ServiceConnection $serviceConnection, ServiceClientFactory $serviceClientFactory): void
    {
        $client = $serviceClientFactory->make($serviceConnection);

        if (! $client instanceof SabnzbdClient) {
            return;
        }

        $settings = $serviceConnection->settings ?? [];
        $cursor = (int) ($settings['last_history_unix'] ?? (Date::now()->subHours(1)->getTimestamp()));

        try {
            $slots = $this->finishedSlotsSince($client, $cursor);
        } catch (Throwable $throwable) {
            $this->warn(sprintf('Failed to poll %s: %s', $serviceConnection->name, UrlQueryRedactor::redact($throwable->getMessage())));

            return;
        }

        $newest = $cursor;

        foreach ($slots as $slot) {
            // Per-slot isolation: one malformed slot must not abort the loop
            // after earlier slots were already recorded — the cursor would
            // never advance and every recorded slot would duplicate (rows +
            // broadcasts) on the next run. The bad slot is retried next sweep
            // only while no later one was recorded; it must not hold them back.
            try {
                $this->recordSlot($serviceConnection, $slot);
                $newest = max($newest, (int) $slot['completed']);
            } catch (Throwable $throwable) {
                Log::warning('PollSabnzbdHistory: failed to record history slot', [
                    'service_connection_id' => $serviceConnection->id,
                    'nzo_id' => $slot['nzo_id'] ?? null,
                    'exception' => $throwable::class,
                    'message' => $throwable->getMessage(),
                ]);
            }
        }

        if ($newest !== $cursor) {
            // Targeted JSON merge onto a FRESH read: the whole-settings
            // read-modify-write raced the admin connection form, which
            // rewrites `settings` and could resurrect a stale cursor (or
            // this save could drop the admin's changes).
            $serviceConnection->refresh();
            $serviceConnection->settings = [
                ...($serviceConnection->settings ?? []),
                'last_history_unix' => $newest,
            ];
            $serviceConnection->save();
        }
    }

    /**
     * The jobs that finished after $cursor, oldest first. SABnzbd also lists
     * jobs it is still verifying or unpacking, with the current time as their
     * `completed`; those are left for the sweep after they really finish.
     *
     * @return list<array<string, mixed>>
     */
    private function finishedSlotsSince(SabnzbdClient $sabnzbdClient, int $cursor): array
    {
        $finished = [];
        $start = 0;

        do {
            $page = $sabnzbdClient->getHistory($start, self::PAGE_SIZE, sinceUnix: $cursor)['slots'] ?? [];
            $reachedCursor = false;

            foreach ($page as $slot) {
                if (! in_array($slot['status'] ?? null, ['Completed', 'Failed'], true)) {
                    continue;
                }

                if ((int) ($slot['completed'] ?? 0) <= $cursor) {
                    $reachedCursor = true;

                    continue;
                }

                // A job finishing between two reads shifts the pages by one.
                $finished[(string) ($slot['nzo_id'] ?? 'row-'.count($finished))] = $slot;
            }

            $start += self::PAGE_SIZE;
        } while (! $reachedCursor && count($page) >= self::PAGE_SIZE && $start < self::MAX_SLOTS);

        usort($finished, static fn (array $a, array $b): int => (int) $a['completed'] <=> (int) $b['completed']);

        return $finished;
    }

    /**
     * @param  array<string, mixed>  $slot
     */
    private function recordSlot(ServiceConnection $serviceConnection, array $slot): void
    {
        $status = (string) ($slot['status'] ?? 'Unknown');
        $name = (string) ($slot['name'] ?? '');
        $failMessage = isset($slot['fail_message']) && $slot['fail_message'] !== ''
            ? (string) $slot['fail_message']
            : null;
        $nzoId = isset($slot['nzo_id']) ? (string) $slot['nzo_id'] : null;

        $action = $status === 'Failed'
            ? 'sabnzbd.download.failed'
            : 'sabnzbd.download.completed';

        $category = $slot['category'] ?? null;
        if (is_string($category) && in_array($category, $serviceConnection->settings['hidden_categories'] ?? [], true)) {
            Log::debug('Skipping hidden category', [
                'service_connection_id' => $serviceConnection->id,
                'nzo_id' => $nzoId,
                'category' => $category,
            ]);

            return;
        }

        ActivityLog::create([
            'service_connection_id' => $serviceConnection->id,
            'action' => $action,
            'description' => $name === '' ? 'SABnzbd download '.strtolower($status) : $name,
            'metadata' => $slot,
        ]);

        event(new SabnzbdDownloadFinished($serviceConnection, $name, $status, $failMessage, $nzoId));
    }
}
