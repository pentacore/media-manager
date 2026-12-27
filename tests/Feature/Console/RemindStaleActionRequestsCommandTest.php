<?php

declare(strict_types=1);

use App\Enums\ActionRequestStatus;
use App\Models\ActionRequest;
use App\Models\User;
use App\Notifications\StaleActionRequestsReminder;
use Illuminate\Support\Facades\Notification;

beforeEach(function (): void {
    Notification::fake();
    $this->freezeSecond();
    $this->admin = User::factory()->admin()->create();
});

function remindStaleRequest(ActionRequestStatus $actionRequestStatus, int $hours, string $title = 'Delete The Expanse'): ActionRequest
{
    return ActionRequest::factory()->create([
        'status' => $actionRequestStatus,
        'title' => $title,
        'created_at' => now()->subHours($hours),
        'updated_at' => now()->subHours($hours),
    ]);
}

test('admins get one digest covering old pending and failed requests', function (): void {
    $member = User::factory()->member()->create();
    remindStaleRequest(ActionRequestStatus::Pending, 30, 'Newer');
    remindStaleRequest(ActionRequestStatus::Pending, 96);
    remindStaleRequest(ActionRequestStatus::Failed, 48);

    $this->artisan('actions:remind-stale')->assertSuccessful();

    Notification::assertSentToTimes($this->admin, StaleActionRequestsReminder::class, 1);
    Notification::assertNotSentTo($member, StaleActionRequestsReminder::class);

    $notification = Notification::sent($this->admin, StaleActionRequestsReminder::class)->sole();
    $data = $notification->toArray($this->admin);

    expect($data['title'])->toBe('3 old actions in the Action Queue')
        ->and($data['message'])->toBe('2 waiting for approval, 1 failed. Oldest: Delete The Expanse (4 days ago).')
        ->and($data['link'])->toBe('/actions/requests')
        ->and($notification->toPush($this->admin)->severity)->toBe('warning')
        ->and($notification->toMail($this->admin)->actionUrl)->toBe(route('actions.requests.index'));
});

test('recent and settled requests send no digest', function (): void {
    remindStaleRequest(ActionRequestStatus::Pending, 23);
    remindStaleRequest(ActionRequestStatus::Failed, 23);
    remindStaleRequest(ActionRequestStatus::Completed, 96);
    remindStaleRequest(ActionRequestStatus::Rejected, 96);

    $this->artisan('actions:remind-stale')->assertSuccessful();

    Notification::assertNotSentTo($this->admin, StaleActionRequestsReminder::class);
});

test('failed requests drop out after a week while pending ones stay', function (): void {
    remindStaleRequest(ActionRequestStatus::Failed, 24 * 8);

    $this->artisan('actions:remind-stale')->assertSuccessful();

    Notification::assertNotSentTo($this->admin, StaleActionRequestsReminder::class);

    $actionRequest = remindStaleRequest(ActionRequestStatus::Pending, 24 * 30);

    $this->artisan('actions:remind-stale')->assertSuccessful();

    $data = Notification::sent($this->admin, StaleActionRequestsReminder::class)->sole()->toArray($this->admin);

    expect($data['pending_count'])->toBe(1)
        ->and($data['failed_count'])->toBe(0)
        ->and($data['link'])->toBe('/actions/requests?request='.$actionRequest->id);
});
