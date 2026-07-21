<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Tests\TestCase;

class NotificationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_notification(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/notifications', [
            'user_id' => $user->id,
            'channel' => 'email',
            'text' => 'Test notification',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'user_id', 'channel', 'status', 'text'],
            ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'channel' => 'email',
            'text' => 'Test notification',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/notifications', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['user_id', 'channel', 'text']);
    }

    public function test_store_validates_channel_enum(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/notifications', [
            'user_id' => $user->id,
            'channel' => 'invalid_channel',
            'text' => 'Test',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['channel']);
    }

    public function test_store_validates_text_max_length(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/notifications', [
            'user_id' => $user->id,
            'channel' => 'email',
            'text' => str_repeat('a', 501),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['text']);
    }

    public function test_show_returns_notification(): void
    {
        $notification = Notification::factory()->create();

        $response = $this->getJson("/api/v1/notifications/{$notification->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $notification->id,
                'channel' => $notification->channel->value,
                'status' => $notification->status->value,
            ]);
    }

    public function test_show_returns_404_for_nonexistent(): void
    {
        $response = $this->getJson('/api/v1/notifications/99999');

        $response->assertNotFound();
    }

    public function test_user_history_returns_notifications(): void
    {
        $user = User::factory()->create();
        Notification::factory()->count(3)->for($user)->create();
        Notification::factory()->count(2)->create();

        $response = $this->getJson("/api/v1/users/{$user->id}/notifications");

        $response->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_user_history_filters_by_status(): void
    {
        $user = User::factory()->create();
        Notification::factory()->pending()->count(2)->for($user)->create();
        Notification::factory()->sent()->count(1)->for($user)->create();

        $response = $this->getJson("/api/v1/users/{$user->id}/notifications?status=pending");

        $response->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_user_history_filters_by_channel(): void
    {
        $user = User::factory()->create();
        Notification::factory()->email()->count(2)->for($user)->create();
        Notification::factory()->telegram()->count(1)->for($user)->create();

        $response = $this->getJson("/api/v1/users/{$user->id}/notifications?channel=email");

        $response->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_user_history_filters_by_date_range(): void
    {
        $user = User::factory()->create();
        Notification::factory()->for($user)->create(['created_at' => now()->subDays(5)]);
        Notification::factory()->for($user)->create(['created_at' => now()->subDays(1)]);

        $response = $this->getJson("/api/v1/users/{$user->id}/notifications?date_from=" . now()->subDays(2)->toDateString());

        $response->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
