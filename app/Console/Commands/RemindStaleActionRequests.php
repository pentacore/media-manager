<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Actions\StaleActionRequestReminder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Description('Send admins one digest of the action requests that have waited too long for approval or a retry.')]
#[Signature('actions:remind-stale {--hours=24 : Include action requests that have waited at least this many hours} {--failed-days=7 : Leave out action requests that failed more than this many days ago}')]
class RemindStaleActionRequests extends Command
{
    public function handle(StaleActionRequestReminder $staleActionRequestReminder): int
    {
        $count = $staleActionRequestReminder->send(
            hours: max(1, (int) $this->option('hours')),
            failedDays: max(1, (int) $this->option('failed-days')),
        );

        $this->info(sprintf('Found %d stale action request(s).', $count));

        return self::SUCCESS;
    }
}
