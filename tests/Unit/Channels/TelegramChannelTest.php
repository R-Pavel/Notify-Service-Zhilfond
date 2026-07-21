<?php

declare(strict_types=1);

namespace Tests\Unit\Channels;

use App\Models\User;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\TelegramChannel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TelegramChannelTest extends TestCase
{
    use RefreshDatabase;

    public function test_supports_telegram_channel(): void
    {
        $channel = new TelegramChannel('fake-token');

        $this->assertTrue($channel->supports('telegram'));
        $this->assertFalse($channel->supports('email'));
    }

    public function test_send_returns_message_id(): void
    {
        $user = User::factory()->create();
        $notification = Notification::factory()->telegram()->for($user)->create([
            'external_id' => '12345678',
        ]);

        $channel = new TelegramChannel('fake-token');
        $result = $channel->send($notification);

        $this->assertIsString($result);
        $this->assertNotEmpty($result);
    }
}
