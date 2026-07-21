<?php

declare(strict_types=1);

namespace Tests\Unit\Channels;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Exceptions\NotificationException;
use Src\Infrastructure\Notification\Channels\ChannelFactory;
use Src\Infrastructure\Notification\Channels\ChannelInterface;
use Tests\TestCase;

class ChannelFactoryTest extends TestCase
{
    public function test_resolves_registered_channel(): void
    {
        $channel = $this->createMock(ChannelInterface::class);
        $channel->method('supports')->with('email')->willReturn(true);

        $factory = new ChannelFactory();
        $factory->register('email', $channel);

        $result = $factory->resolve(NotificationChannel::Email);

        $this->assertSame($channel, $result);
    }

    public function test_throws_exception_for_unregistered_channel(): void
    {
        $factory = new ChannelFactory();

        $this->expectException(NotificationException::class);
        $this->expectExceptionMessage('Notification channel [email] not found.');

        $factory->resolve(NotificationChannel::Email);
    }

    public function test_resolves_correct_channel_from_multiple(): void
    {
        $email = $this->createMock(ChannelInterface::class);
        $email->method('supports')->willReturnMap([
            ['email' => true],
            ['telegram' => false],
        ]);

        $telegram = $this->createMock(ChannelInterface::class);
        $telegram->method('supports')->willReturnMap([
            ['email' => false],
            ['telegram' => true],
        ]);

        $factory = new ChannelFactory();
        $factory->register('email', $email);
        $factory->register('telegram', $telegram);

        $this->assertSame($email, $factory->resolve(NotificationChannel::Email));
        $this->assertSame($telegram, $factory->resolve(NotificationChannel::Telegram));
    }
}
