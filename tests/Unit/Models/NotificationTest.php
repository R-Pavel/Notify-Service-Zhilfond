<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_notification_with_valid_data(): void
    {
        $user = User::factory()->create();

        $notification = Notification::create([
            'user_id' => $user->id,
            'channel' => NotificationChannel::Email,
            'status' => NotificationStatus::Pending,
            'text' => 'Test notification',
        ]);

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'user_id' => $user->id,
            'channel' => 'email',
            'status' => 'pending',
            'text' => 'Test notification',
        ]);
    }

    public function test_mark_as_sent_sets_status_and_delivered_at(): void
    {
        $notification = Notification::factory()->pending()->create();

        $notification->markAsSent('ext_123');

        $this->assertEquals(NotificationStatus::Sent, $notification->fresh()->status);
        $this->assertEquals('ext_123', $notification->fresh()->external_id);
        $this->assertNotNull($notification->fresh()->delivered_at);
    }

    public function test_mark_as_sent_without_external_id(): void
    {
        $notification = Notification::factory()->pending()->create();

        $notification->markAsSent();

        $this->assertEquals(NotificationStatus::Sent, $notification->fresh()->status);
        $this->assertNull($notification->fresh()->external_id);
    }

    public function test_mark_as_failed_sets_status_and_error(): void
    {
        $notification = Notification::factory()->pending()->create();

        $notification->markAsFailed('Connection timeout');

        $this->assertEquals(NotificationStatus::Failed, $notification->fresh()->status);
        $this->assertEquals('Connection timeout', $notification->fresh()->error_message);
    }

    public function test_scope_pending_returns_only_pending(): void
    {
        Notification::factory()->pending()->count(3)->create();
        Notification::factory()->sent()->count(2)->create();

        $pending = Notification::pending()->get();

        $this->assertCount(3, $pending);
        $pending->each(fn ($n) => $this->assertEquals(NotificationStatus::Pending, $n->status));
    }

    public function test_scope_for_channel_filters_by_channel(): void
    {
        Notification::factory()->email()->count(2)->create();
        Notification::factory()->telegram()->count(3)->create();

        $email = Notification::forChannel(NotificationChannel::Email)->get();

        $this->assertCount(2, $email);
        $email->each(fn ($n) => $this->assertEquals(NotificationChannel::Email, $n->channel));
    }

    public function test_scope_for_user_filters_by_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Notification::factory()->count(3)->for($user)->create();
        Notification::factory()->count(2)->for($other)->create();

        $userNotifications = Notification::forUser($user->id)->get();

        $this->assertCount(3, $userNotifications);
    }

    public function test_belongs_to_user_relationship(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->for($user)->create();

        $this->assertNotNull($notification->user);
        $this->assertEquals($user->id, $notification->user->id);
    }
}
