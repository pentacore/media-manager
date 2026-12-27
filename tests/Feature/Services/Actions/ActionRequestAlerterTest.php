<?php

declare(strict_types=1);

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Models\ActionTypeConfig;
use App\Models\NotificationPreference;
use App\Models\User;
use App\Notifications\ActionRequestNeedsAttention;
use App\Notifications\Channels\NtfyChannel;
use App\Services\Actions\ActionDescription;
use App\Services\Actions\ActionOrchestrator;
use App\Services\Notifications\AdminNotifier;
use Illuminate\Support\Facades\Notification;

beforeEach(function (): void {
    Notification::fake();
    $this->admin = User::factory()->admin()->create();
});

test('admins are alerted once when an action needs approval', function (): void {
    $member = User::factory()->member()->create();
    ActionTypeConfig::factory()->create(['type' => 'delete_series', 'requires_approval' => true, 'is_enabled' => true]);

    $actionRequest = resolve(ActionOrchestrator::class)->dispatch(
        type: 'delete_series',
        sourceService: 'emby',
        targetService: 'sonarr',
        payload: [],
        description: new ActionDescription('Delete The Expanse', 'Removes the series.'),
    );

    Notification::assertSentToTimes($this->admin, ActionRequestNeedsAttention::class, 1);
    Notification::assertNotSentTo($member, ActionRequestNeedsAttention::class);
    Notification::assertSentTo($this->admin, function (ActionRequestNeedsAttention $notification) use ($actionRequest): bool {
        $data = $notification->toArray($this->admin);

        return $data['title'] === 'Action needs approval'
            && $data['message'] === 'Delete The Expanse'
            && $data['link'] === '/actions/requests?request='.$actionRequest->id;
    });
});

test('requests that do not wait on a person do not alert', function (ActionRequestStatus $actionRequestStatus): void {
    ActionRequest::factory()->create(['status' => $actionRequestStatus]);

    Notification::assertNothingSent();
})->with([ActionRequestStatus::Approved, ActionRequestStatus::Completed, ActionRequestStatus::Rejected]);

test('requests announced by their own source do not alert twice', function (array $attributes): void {
    ActionRequest::factory()->create($attributes);

    Notification::assertNothingSent();
})->with([
    'decision agent' => [['origin' => 'agent']],
    'automatic subtitle check' => [['payload' => ['auto_check_key' => 'sonarr:1:2']]],
]);

test('a failed request alerts without the internal failure message', function (): void {
    $actionRequest = ActionRequest::factory()->create(['status' => ActionRequestStatus::Executing, 'title' => 'Delete The Expanse']);

    $actionRequest->update([
        'status' => ActionRequestStatus::Failed,
        'result' => ['success' => false, 'reason' => 'retries_exhausted', 'message' => 'secret http://10.0.0.1'],
    ]);

    Notification::assertSentToTimes($this->admin, ActionRequestNeedsAttention::class, 1);
    Notification::assertSentTo($this->admin, fn (ActionRequestNeedsAttention $notification): bool => $notification->severityKey() === 'error'
        && $notification->toPush($this->admin)->body === 'Delete The Expanse (retries exhausted)');
});

test('a request the stuck reconciler fails alerts too', function (ActionRequestStatus $actionRequestStatus): void {
    $actionRequest = ActionRequest::factory()->create(['status' => $actionRequestStatus]);
    ActionRequest::query()->whereKey($actionRequest->id)->update(['updated_at' => now()->subHours(30)]);

    $this->artisan('actions:reconcile-stuck')->assertSuccessful();

    expect($actionRequest->fresh()->status)->toBe(ActionRequestStatus::Failed);
    Notification::assertSentToTimes($this->admin, ActionRequestNeedsAttention::class, 1);
})->with([ActionRequestStatus::Executing, ActionRequestStatus::Approved]);

test('a burst collapses into one closing alert', function (): void {
    ActionRequest::factory()->count(10)->create();

    Notification::assertSentToTimes($this->admin, ActionRequestNeedsAttention::class, 6);
    $last = Notification::sent($this->admin, ActionRequestNeedsAttention::class)->last();

    expect($last->title)->toBe('More actions need approval')
        ->and($last->toArray($this->admin)['link'])->toBe('/actions/requests');

    $this->travel(6)->minutes();
    ActionRequest::factory()->create();

    Notification::assertSentToTimes($this->admin, ActionRequestNeedsAttention::class, 7);
});

test('a failing alert never breaks the request', function (): void {
    $this->mock(AdminNotifier::class)->shouldReceive('send')->andThrow(new RuntimeException('queue down'));

    expect(ActionRequest::factory()->create()->exists)->toBeTrue();
});

test('approval and failure alerts follow separate preferences', function (): void {
    NotificationPreference::query()->create([
        'user_id' => $this->admin->id,
        'notification_class' => ActionRequestNeedsAttention::class,
        'severity' => 'error',
        'database' => true,
        'broadcast' => false,
        'mail' => true,
        'ntfy' => true,
    ]);

    $approval = new ActionRequestNeedsAttention(false, 'sonarr', 'Action needs approval', 'Delete', 1);
    $failure = new ActionRequestNeedsAttention(true, 'sonarr', 'Action failed', 'Delete', 1);

    expect($approval->via($this->admin))->toBe(['database', 'broadcast'])
        ->and($failure->via($this->admin->fresh()))->toBe(['database', 'mail', NtfyChannel::class])
        ->and($failure->toMail($this->admin)->actionUrl)->toBe(route('actions.requests.index', ['request' => 1]));
});
