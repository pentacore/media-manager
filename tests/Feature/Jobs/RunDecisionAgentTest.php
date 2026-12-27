<?php

declare(strict_types=1);

use App\Ai\Agents\DecisionAgent;
use App\Ai\Decision\DecisionPrompt;
use App\Ai\Decision\DecisionRunContext;
use App\Enums\AgentDecisionStatus;
use App\Jobs\RunDecisionAgent;
use App\Models\ActionRequest;
use App\Models\AgentDecision;
use App\Models\ServiceConnection;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Notifications\DecisionAgentActed;
use App\Services\AiBudget\AiBudgetExceededException;
use App\Services\AiBudget\AiBudgetGuard;
use App\Settings\DecisionAgentSettings;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\Attributes\Timeout;
use Illuminate\Queue\Attributes\UniqueFor;
use Illuminate\Support\Facades\Notification;
use Laravel\Ai\Responses\Data\ToolCall;

beforeEach(function (): void {
    config(['mediamanager.ai.enabled' => true]);
    resolve(DecisionAgentSettings::class)->setEnabled(true);
});

function runJob(?int $webhookEventId, string $service = 'sonarr', string $eventType = 'ManualInteractionRequired', array $payload = ['eventType' => 'ManualInteractionRequired']): void
{
    app()->call([new RunDecisionAgent($webhookEventId, $service, $eventType, $payload), 'handle']);
}

test('records a NoAction decision when the agent proposes nothing', function (): void {
    DecisionAgent::fake(['Nothing actionable here — the import will clear on the next pass.']);
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    $decision = AgentDecision::firstWhere('webhook_event_id', $event->id);
    expect($decision)->not->toBeNull();
    expect($decision->status)->toBe(AgentDecisionStatus::NoAction);
    expect($decision->actions_count)->toBe(0);
    expect($decision->summary)->toContain('Nothing actionable');
});

test('is idempotent — a second run for the same event does nothing', function (): void {
    DecisionAgent::fake(['summary']);
    $event = WebhookEvent::factory()->create();
    AgentDecision::factory()->create(['webhook_event_id' => $event->id]);

    runJob($event->id);

    expect(AgentDecision::where('webhook_event_id', $event->id)->count())->toBe(1);
});

test('a second event about the same subject inside the cooldown is skipped', function (): void {
    DecisionAgent::fake(['summary one', 'summary two']);
    $first = WebhookEvent::factory()->create();
    $second = WebhookEvent::factory()->create();
    $payload = ['eventType' => 'Grab', 'series' => ['id' => 42]];

    runJob($first->id, eventType: 'Grab', payload: $payload);
    runJob($second->id, eventType: 'Grab', payload: $payload);

    expect(AgentDecision::count())->toBe(1)
        ->and(AgentDecision::first()->webhook_event_id)->toBe($first->id);
});

test('events about different subjects are not throttled by each other', function (): void {
    DecisionAgent::fake(['summary one', 'summary two']);
    $first = WebhookEvent::factory()->create();
    $second = WebhookEvent::factory()->create();

    runJob($first->id, eventType: 'Grab', payload: ['eventType' => 'Grab', 'series' => ['id' => 42]]);
    runJob($second->id, eventType: 'Grab', payload: ['eventType' => 'Grab', 'series' => ['id' => 43]]);

    expect(AgentDecision::count())->toBe(2);
});

test('a Grab cooldown for a series does not block a later stuck import for the same series', function (): void {
    DecisionAgent::fake(['grab summary', 'stuck import summary']);
    $first = WebhookEvent::factory()->create();
    $second = WebhookEvent::factory()->create();

    runJob($first->id, eventType: 'Grab', payload: ['eventType' => 'Grab', 'series' => ['id' => 42]]);
    runJob($second->id, eventType: 'ManualInteractionRequired', payload: [
        'eventType' => 'ManualInteractionRequired',
        'series' => ['id' => 42],
        'downloadId' => 'abc123',
    ]);

    expect(AgentDecision::count())->toBe(2);
});

test('two stuck imports for the same download inside the cooldown are throttled', function (): void {
    DecisionAgent::fake(['summary one', 'summary two']);
    $first = WebhookEvent::factory()->create();
    $second = WebhookEvent::factory()->create();
    $payload = ['eventType' => 'ManualInteractionRequired', 'series' => ['id' => 42], 'downloadId' => 'abc123'];

    runJob($first->id, eventType: 'ManualInteractionRequired', payload: $payload);
    runJob($second->id, eventType: 'ManualInteractionRequired', payload: $payload);

    expect(AgentDecision::count())->toBe(1)
        ->and(AgentDecision::first()->webhook_event_id)->toBe($first->id);
});

test('two stuck imports for the same downloadInfo.downloadId inside the cooldown are throttled', function (): void {
    DecisionAgent::fake(['summary one', 'summary two']);
    $first = WebhookEvent::factory()->create();
    $second = WebhookEvent::factory()->create();
    $payload = [
        'eventType' => 'ManualInteractionRequired',
        'series' => ['id' => 42],
        'downloadInfo' => ['downloadId' => 'xyz789'],
    ];

    runJob($first->id, eventType: 'ManualInteractionRequired', payload: $payload);
    runJob($second->id, eventType: 'ManualInteractionRequired', payload: $payload);

    expect(AgentDecision::count())->toBe(1)
        ->and(AgentDecision::first()->webhook_event_id)->toBe($first->id);
});

test('does not run when the agent is disabled', function (): void {
    resolve(DecisionAgentSettings::class)->setEnabled(false);
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    expect(AgentDecision::count())->toBe(0);
});

test('records a Failed decision when the budget hard cap is hit', function (): void {
    $this->mock(AiBudgetGuard::class)
        ->shouldReceive('enforce')
        ->andThrow(new AiBudgetExceededException(10.0, 5.0));

    $event = WebhookEvent::factory()->create();
    runJob($event->id);

    $decision = AgentDecision::firstWhere('webhook_event_id', $event->id);
    expect($decision->status)->toBe(AgentDecisionStatus::Failed);
    expect($decision->summary)->toContain('budget');
});

test('uniqueId is stable per webhook event', function (): void {
    $a = new RunDecisionAgent(42, 'sonarr', 'X', []);
    $b = new RunDecisionAgent(42, 'sonarr', 'X', []);

    expect($a->uniqueId())->toBe($b->uniqueId());
    expect($a->uniqueId())->toBe('decision:42');
});

test('job has unique lock timeout and unique-for duration', function (): void {
    $job = new RunDecisionAgent(null, 'sonarr', 'test', []);
    $reflection = new ReflectionClass($job);

    expect($reflection->getAttributes(Timeout::class)[0]->newInstance()->timeout)->toBe(240)
        ->and($reflection->getAttributes(UniqueFor::class)[0]->newInstance()->uniqueFor)->toBe(600);
});

test('a trimmed event still hands its payload snapshot and connection to the decision run', function (): void {
    $connection = ServiceConnection::factory()->sonarr()->create();
    $payload = ['eventType' => 'ManualInteractionRequired', 'series' => ['id' => 42], 'downloadId' => 'dl-1'];
    $captured = null;
    DecisionAgent::fake([function () use (&$captured): string {
        $captured = resolve(DecisionRunContext::class);

        return 'summary';
    }]);

    app()->call([new RunDecisionAgent(
        webhookEventId: 987654,
        service: 'sonarr',
        eventType: 'ManualInteractionRequired',
        payload: $payload,
        serviceConnectionId: $connection->id,
    ), 'handle']);

    expect($captured)->toBeInstanceOf(DecisionRunContext::class)
        ->and($captured->webhookEventId)->toBeNull()
        ->and($captured->eventPayload)->toBe($payload)
        ->and($captured->originConnectionId)->toBe($connection->id);
});

test('a persisted event without a carried connection falls back to the event row connection', function (): void {
    $connection = ServiceConnection::factory()->sonarr()->create();
    $event = WebhookEvent::factory()->for($connection, 'serviceConnection')->create();
    $captured = null;
    DecisionAgent::fake([function () use (&$captured): string {
        $captured = resolve(DecisionRunContext::class);

        return 'summary';
    }]);

    runJob($event->id);

    expect($captured->webhookEventId)->toBe($event->id)
        ->and($captured->originConnectionId)->toBe($connection->id);
});

test('a run the worker stops leaves a Failed decision with the reason', function (): void {
    $event = WebhookEvent::factory()->create();

    new RunDecisionAgent($event->id, 'sonarr', 'Grab', ['eventType' => 'Grab', 'series' => ['id' => 42]])
        ->failed(new RuntimeException('App\Jobs\RunDecisionAgent has timed out.'));

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->service->toBe('sonarr')
        ->event_type->toBe('Grab')
        ->summary->toBe('Agent run stopped by the worker: App\Jobs\RunDecisionAgent has timed out.')
        ->actions_count->toBe(0)
        ->action_request_ids->toBe([]);
});

test('a stopped run links the actions it queued before the worker stopped it', function (): void {
    $event = WebhookEvent::factory()->create();
    $actionRequest = ActionRequest::factory()->create(['webhook_event_id' => $event->id]);

    new RunDecisionAgent($event->id, 'sonarr', 'ManualInteractionRequired', ['downloadId' => 'dl-1'])
        ->failed(new RuntimeException('killed'));

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->actions_count->toBe(1)
        ->action_request_ids->toBe([$actionRequest->id]);
});

test('a run that already recorded its outcome is left alone by the failed callback', function (): void {
    $event = WebhookEvent::factory()->create();
    AgentDecision::factory()->create([
        'webhook_event_id' => $event->id,
        'status' => AgentDecisionStatus::NoAction,
        'summary' => 'Nothing to do.',
    ]);

    new RunDecisionAgent($event->id, 'sonarr', 'Grab', [])->failed(new RuntimeException('late failure'));

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::NoAction)
        ->summary->toBe('Nothing to do.');
});

test('a stopped run for a trimmed event still records a Failed decision', function (): void {
    new RunDecisionAgent(987654, 'radarr', 'Grab', ['movie' => ['id' => 5]])->failed(null);

    expect(AgentDecision::query()->sole())
        ->webhook_event_id->toBeNull()
        ->service->toBe('radarr')
        ->status->toBe(AgentDecisionStatus::Failed)
        ->summary->toBe('Agent run stopped by the worker: no reason given.');
});

test('a failed agent run stores its error without upstream paths or credentials', function (): void {
    DecisionAgent::fake(fn (): never => throw new RuntimeException('Provider said: cannot read /srv/keys/openai.key via https://api.example/v1?key=sk-live-123'));
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->summary->toBe('Agent run failed: Provider said: cannot read [redacted path] via https://api.example/v1?[redacted]');
});

test('a failed agent run with an empty error blames the agent, not an upstream service', function (): void {
    DecisionAgent::fake(fn (): never => throw new RuntimeException('   '));
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->summary->toBe('Agent run failed: The agent failed without a usable description.');
});

test('a run the worker stops stores the reason without upstream paths', function (): void {
    $event = WebhookEvent::factory()->create();

    new RunDecisionAgent($event->id, 'sonarr', 'Grab', [])->failed(new RuntimeException('cURL error 28 reading /var/lib/sonarr/sonarr.db'));

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole()->summary)
        ->toBe('Agent run stopped by the worker: cURL error 28 reading [redacted path]');
});

test('a summary longer than the decision budget is cut to 4000 characters without an ellipsis', function (): void {
    DecisionAgent::fake([str_repeat('a', 5000)]);
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole()->summary)->toBe(str_repeat('a', 4000));
});

test('a run for a trimmed event records its decision without an event link', function (): void {
    $this->mock(AiBudgetGuard::class)
        ->shouldReceive('enforce')
        ->andThrow(new AiBudgetExceededException(10.0, 5.0));

    runJob(987654);

    expect(AgentDecision::query()->sole())
        ->webhook_event_id->toBeNull()
        ->status->toBe(AgentDecisionStatus::Failed)
        ->actions_count->toBe(0)
        ->action_request_ids->toBe([]);
});

test("a run's own outcome replaces a decision row written for the same event while it ran", function (): void {
    $event = WebhookEvent::factory()->create();
    DecisionAgent::fake(function () use ($event): string {
        AgentDecision::factory()->create([
            'webhook_event_id' => $event->id,
            'status' => AgentDecisionStatus::Failed,
            'summary' => 'Written meanwhile.',
        ]);

        return 'Nothing to do.';
    });

    runJob($event->id);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::NoAction)
        ->summary->toBe('Nothing to do.')
        ->actions_count->toBe(0);
});

test('an agent answer stores the run invocation id on the decision', function (): void {
    DecisionAgent::fake(['Nothing to do.']);
    $event = WebhookEvent::factory()->create();

    runJob($event->id);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole()->invocation_id)->toBeString()->not->toBe('');
});

test('a failed agent run and a worker-stopped run store no invocation id', function (): void {
    DecisionAgent::fake(fn (): never => throw new RuntimeException('boom'));
    $event = WebhookEvent::factory()->create();
    runJob($event->id);

    $stopped = WebhookEvent::factory()->create();
    new RunDecisionAgent($stopped->id, 'sonarr', 'Grab', ['eventType' => 'Grab'])->failed(new RuntimeException('timed out'));

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole()->invocation_id)->toBeNull()
        ->and(AgentDecision::query()->where('webhook_event_id', $stopped->id)->sole()->invocation_id)->toBeNull();
});

test('an agent run with time to spare prompts with the full per-call timeout', function (): void {
    DecisionAgent::fake(['Nothing to do.']);

    runJob(WebhookEvent::factory()->create()->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    DecisionAgent::assertPrompted(fn ($prompt): bool => $prompt->timeout === RunDecisionAgent::AGENT_CALL_TIMEOUT_SECONDS);
});

test('an agent run near its deadline prompts with a timeout cut to the time left', function (): void {
    $this->freezeTime();
    DecisionAgent::fake(['Nothing to do.']);
    $this->mock(AiBudgetGuard::class)
        ->shouldReceive('enforce')
        ->andReturnUsing(function (): void {
            $this->travel(RunDecisionAgent::TIMEOUT_SECONDS - RunDecisionAgent::RUN_DEADLINE_RESERVE_SECONDS - 40)->seconds();
        });
    $providers = count((new DecisionAgent)->provider());

    runJob(WebhookEvent::factory()->create()->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    $expected = max(RunDecisionAgent::MIN_AGENT_CALL_TIMEOUT_SECONDS, intdiv(40 - RunDecisionAgent::AGENT_CALL_MARGIN_SECONDS, $providers));

    DecisionAgent::assertPrompted(fn ($prompt): bool => $prompt->timeout === $expected && $expected < RunDecisionAgent::AGENT_CALL_TIMEOUT_SECONDS);
});

test('an agent run past its deadline still prompts with the minimum timeout', function (): void {
    $this->freezeTime();
    DecisionAgent::fake(['Nothing to do.']);
    $this->mock(AiBudgetGuard::class)
        ->shouldReceive('enforce')
        ->andReturnUsing(function (): void {
            $this->travel(RunDecisionAgent::TIMEOUT_SECONDS)->seconds();
        });

    runJob(WebhookEvent::factory()->create()->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    DecisionAgent::assertPrompted(fn ($prompt): bool => $prompt->timeout === RunDecisionAgent::MIN_AGENT_CALL_TIMEOUT_SECONDS);
});

test('the run deadline follows the admin run time limit', function (): void {
    $this->freezeTime();
    resolve(DecisionAgentSettings::class)->setRunTimeLimit(60);
    DecisionAgent::fake(['Nothing to do.']);
    $this->mock(AiBudgetGuard::class)
        ->shouldReceive('enforce')
        ->andReturnUsing(function (): void {
            $this->travel(30)->seconds();
        });
    $providers = count((new DecisionAgent)->provider());

    runJob(WebhookEvent::factory()->create()->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    $expected = max(RunDecisionAgent::MIN_AGENT_CALL_TIMEOUT_SECONDS, intdiv(30 - RunDecisionAgent::AGENT_CALL_MARGIN_SECONDS, $providers));

    DecisionAgent::assertPrompted(fn ($prompt): bool => $prompt->timeout === $expected);
});

test('a multi-step run that reaches its deadline between steps records a Failed decision', function (): void {
    $this->freezeTime();
    $steps = 0;
    DecisionAgent::fake(function () use (&$steps): ToolCall|string {
        $steps++;

        if ($steps === 1) {
            $this->travel(RunDecisionAgent::TIMEOUT_SECONDS)->seconds();

            return new ToolCall(id: 'c1', name: 'GetServiceStatusTool', arguments: []);
        }

        return 'Should never be reached.';
    });
    $event = WebhookEvent::factory()->create();

    runJob($event->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    expect($steps)->toBe(1)
        ->and(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->summary->toStartWith('Agent run failed: The decision run reached its time limit');
});

test('an agent call that times out records a Failed decision with the reason', function (): void {
    DecisionAgent::fake(fn (): never => throw new ConnectionException('cURL error 28: Operation timed out after 20001 milliseconds with 0 bytes received'));
    $event = WebhookEvent::factory()->create();

    runJob($event->id, eventType: 'Grab', payload: ['eventType' => 'Grab']);

    expect(AgentDecision::query()->where('webhook_event_id', $event->id)->sole())
        ->status->toBe(AgentDecisionStatus::Failed)
        ->summary->toBe('Agent run failed: cURL error 28: Operation timed out after 20001 milliseconds with 0 bytes received');
});

test('the agent is prompted with the shared decision prompt', function (): void {
    DecisionAgent::fake(['ok']);
    $payload = ['eventType' => 'Grab', 'series' => ['id' => 7, 'title' => 'Dune']];

    runJob(null, 'sonarr', 'Grab', $payload);

    DecisionAgent::assertPrompted(fn ($prompt): bool => $prompt->prompt === DecisionPrompt::build('sonarr', 'Grab', $payload));
});

test('the same series id on two connections is two subjects', function (): void {
    DecisionAgent::fake(['summary one', 'summary two']);
    $payload = ['eventType' => 'Grab', 'series' => ['id' => 42]];

    foreach (ServiceConnection::factory()->sonarr()->count(2)->create() as $connection) {
        $event = WebhookEvent::factory()->create(['service_connection_id' => $connection->id]);
        app()->call([new RunDecisionAgent($event->id, 'sonarr', 'Grab', $payload, $connection->id), 'handle']);
    }

    expect(AgentDecision::count())->toBe(2);
});

test('a run that fails after queuing a request still notifies admins', function (): void {
    Notification::fake();
    $admin = User::factory()->admin()->create();
    DecisionAgent::fake(function (): never {
        resolve(DecisionRunContext::class)->recordDispatched(ActionRequest::factory()->create(['origin' => 'agent']));

        throw new RuntimeException('provider down');
    });

    runJob(WebhookEvent::factory()->create()->id);

    Notification::assertSentToTimes($admin, DecisionAgentActed::class, 1);
});
