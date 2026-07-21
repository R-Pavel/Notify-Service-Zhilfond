<?php

declare(strict_types=1);

namespace Tests\Unit\Channels;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\TelegramChannel;
use Tests\TestCase;

class TelegramChannelTest extends TestCase
{
    use RefreshDatabase;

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
