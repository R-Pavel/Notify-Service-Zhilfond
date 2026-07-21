<?php

declare(strict_types=1);

namespace Tests\Unit\Channels;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailer;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\EmailChannel;
use Tests\TestCase;

class EmailChannelTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_delivers_email(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        $notification = Notification::factory()->email()->for($user)->create([
            'text' => 'Hello from test',
        ]);

        $mailer = $this->createMock(Mailer::class);
        $mailer->expects($this->once())
            ->method('raw')
            ->with($this->equalTo('Hello from test'));

        $channel = new EmailChannel($mailer);
        $result = $channel->send($notification);

        $this->assertNull($result);
    }
}
