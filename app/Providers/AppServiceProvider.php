<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\QueueLane;
use App\Events\ActionRequestCreated;
use App\Events\ActionRequestStatusChanged;
use App\Events\ServiceHealthChanged;
use App\Events\WebhookEventProcessed;
use App\Events\WebhookReceived;
use App\Jobs\ReconcileBazarrConnection;
use App\Listeners\RebroadcastDashboardStats;
use App\Listeners\RunDecisionAgentForWebhook;
use App\Models\Server;
use App\Observers\DatabaseNotificationObserver;
use App\Services\Notifications\WebPushConfig;
use App\Services\Whisparr\WhisparrItemIndex;
use App\Settings\AiSettings;
use App\Settings\AppSettings;
use App\Settings\DecisionAgentSettings;
use App\Support\Abilities;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\DevCommands;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Telescope\TelescopeApplicationServiceProvider;
use Override;
use SocialiteProviders\Authentik\AuthentikExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        $this->app->singleton(AppSettings::class);
        // Scoped, not singleton: AiSettings carries a per-request AiMode
        // override (withMode()); under Octane a singleton would leak one
        // request's override into every later request served by the worker.
        $this->app->scoped(AiSettings::class);
        // Scoped, not singleton: WhisparrItemIndex keeps one request's (or
        // queued job's) read of the cached Whisparr library list; under
        // Octane a singleton would serve that list to every later request.
        $this->app->scoped(WhisparrItemIndex::class);
        $this->app->singleton(DecisionAgentSettings::class);
        $this->app->singleton(WebPushConfig::class, fn (): WebPushConfig => WebPushConfig::fromConfig());

        // Telescope is a require-dev package; the wrapper provider extends
        // Laravel\Telescope\TelescopeApplicationServiceProvider, so registering
        // it without the package present would fatal on autoload.
        if ($this->app->environment('local') && class_exists(TelescopeApplicationServiceProvider::class)) {
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureDevCommands();
        Abilities::define();
        RateLimiter::for(
            'bazarr-reconciliation',
            fn (ReconcileBazarrConnection $reconcileBazarrConnection): Limit => Limit::perMinute(30)->by((string) $reconcileBazarrConnection->connectionId),
        );
        RateLimiter::for(
            'seerr-request',
            fn (Request $request): Limit => Limit::perMinute(10)->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())),
        );
        RateLimiter::for(
            'release-search',
            fn (Request $request): Limit => Limit::perMinute(6)
                ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip()))
                ->response(fn (): JsonResponse => response()->json(['message' => __('Too many release searches — wait a moment.')], 429)),
        );
        RateLimiter::for(
            'webhooks',
            fn (Request $request): Limit => Limit::perMinute(max(1, (int) config('mediamanager.webhooks.rate_limit_per_minute', 300)))
                ->by((string) $request->ip()),
        );
        // Enrollment is limited per IP; reports per server, which agent.token puts on the request (it runs before this throttle).
        RateLimiter::for('agent', function (Request $request): Limit {
            if ($request->route()?->getName() === 'agent.enroll') {
                return Limit::perMinute(max(1, (int) config('mediamanager.monitoring.enroll_rate_limit_per_minute', 10)))->by('enroll:'.$request->ip());
            }

            $server = $request->attributes->get('server');

            return Limit::perMinute(max(1, (int) config('mediamanager.monitoring.report_rate_limit_per_minute', 30)))
                ->by('report:'.($server instanceof Server ? $server->id : $request->ip()));
        });
        // Named so it gets its own bucket: an unnamed `throttle:N,1` keys
        // solely on the user id, shared across every other unnamed throttle
        // in the app (heartbeat, password update, notification tests, ...),
        // so a busy tab could exhaust this budget before the user ever ran
        // a check.
        RateLimiter::for(
            'health-checks',
            fn (Request $request): Limit => Limit::perMinute(6)->by((string) $request->user()?->getAuthIdentifier()),
        );
        Event::listen(SocialiteWasCalled::class, AuthentikExtendSocialite::class);

        // Pipe the four high-signal upstream events through the debounced
        // dashboard-stats job so the four counters stay current without
        // waiting for the every-5-minute cron.
        foreach ([
            WebhookReceived::class,
            ActionRequestCreated::class,
            ActionRequestStatusChanged::class,
            ServiceHealthChanged::class,
        ] as $event) {
            Event::listen($event, RebroadcastDashboardStats::class);
        }

        // Hand processed webhooks to the autonomous DecisionAgent (gated by
        // its own settings + event allowlist inside the listener).
        //
        // RecordWebhookStatistics also listens to WebhookEventProcessed but is
        // NOT registered here: Laravel's default event discovery (scanning
        // app/Listeners) already binds it, and a second manual binding would
        // double-count. RunDecisionAgentForWebhook tolerates its own double
        // binding only because its handler is idempotent.
        Event::listen(WebhookEventProcessed::class, RunDecisionAgentForWebhook::class);

        DatabaseNotification::observe(DatabaseNotificationObserver::class);
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    /**
     * `php artisan dev` (behind `composer dev`): Octane and Reverb register their
     * own `server` and `reverb` processes; the default queue listener only works
     * the `default` queue, so listen on every QueueLane like the production worker.
     */
    private function configureDevCommands(): void
    {
        DevCommands::artisan(sprintf('queue:listen --queue=%s --tries=1 --timeout=0', implode(',', QueueLane::values())), 'queue');
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
