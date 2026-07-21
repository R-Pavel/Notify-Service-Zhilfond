<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Exceptions\NotificationException;

class ChannelFactory
{
    /** @var array<string, ChannelInterface> */
    private array $channels = [];

    public function register(string $name, ChannelInterface $channel): void
    {
        $this->channels[$name] = $channel;
    }

    public function resolve(NotificationChannel $channel): ChannelInterface
    {
        $implementation = $this->channels[$channel->value] ?? null;

        if (! $implementation) {
            throw NotificationException::channelNotFound($channel->value);
        }

        return $implementation;
    }
}
