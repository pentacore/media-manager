<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Events\ServiceLatestVersionFetched;
use App\Models\ServiceConnection;
use App\Notifications\ServiceUpdateAvailable;
use App\Services\GitHub\GitHubReleaseClient;
use App\Services\Notifications\AdminNotifier;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class FetchLatestServiceVersion implements ShouldQueue
{
    use Batchable;
    use Queueable;

    /**
     * Deleting the underlying model while this job is queued must drop the
     * job silently instead of filling failed_jobs with
     * ModelNotFoundException noise.
     */
    public bool $deleteWhenMissingModels = true;

    public int $tries = 2;

    public int $backoff = 30;

    /**
     * Below the workers' --timeout (300s) and redis retry_after (330s); no
     * tighter bound is known for this job.
     */
    public int $timeout = 270;

    public const array REPO_MAP = [
        'sonarr' => 'Sonarr/Sonarr',
        'radarr' => 'Radarr/Radarr',
        'bazarr' => 'morpheus65535/bazarr',
        'prowlarr' => 'Prowlarr/Prowlarr',
        'seerr' => 'seerr-team/seerr',
        'sabnzbd' => 'sabnzbd/sabnzbd',
        'emby' => 'MediaBrowser/Emby.Releases', // Emby is closed-source, but this is the canonical repo and latest release should be correct
        'whisparr' => 'Whisparr/Whisparr',
    ];

    public function __construct(public ServiceConnection $serviceConnection) {}

    /**
     * Widened from the literal shape: a service type without an entry has no repo to poll.
     *
     * @return array<string, string>
     */
    private function repoMap(): array
    {
        return self::REPO_MAP;
    }

    public function handle(GitHubReleaseClient $gitHubReleaseClient): void
    {
        $repo = $this->repoMap()[$this->serviceConnection->type->value] ?? null;

        if ($repo === null) {
            return;
        }

        $latest = $gitHubReleaseClient->latestRelease($repo);

        if ($latest === null) {
            return;
        }

        $previousLatest = $this->serviceConnection->latest_version;
        $current = $this->serviceConnection->version;

        $this->serviceConnection->forceFill(['latest_version' => $latest])->saveQuietly();

        if ($this->serviceConnection->wasChanged('latest_version')) {
            event(new ServiceLatestVersionFetched($this->serviceConnection->fresh()));
        }

        // Notify only when this is a *newly* discovered upgrade. We require the
        // installed version to be known (otherwise we can't tell it's an upgrade)
        // and the GitHub-reported tag to differ from the previous tag (no
        // re-spam) and to be newer than the installed version.
        if ($current === null || $latest === $previousLatest || ! $this->serviceConnection->updateAvailable()) {
            return;
        }

        resolve(AdminNotifier::class)->send(new ServiceUpdateAvailable(
            $this->serviceConnection,
            $latest,
            $current,
        ));
    }
}
