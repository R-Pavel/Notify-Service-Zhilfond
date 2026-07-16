<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Exceptions\NotificationException;

class ChannelFactory
{
    /** @var NotificationChannelInterface[] */
    private array $channels = [];

    public function __construct(iterable $channels)
    {
        foreach ($channels as $channel) {
            $this->channels[] = $channel;
        }
    }

    public function resolve(NotificationChannel $channel): NotificationChannelInterface
    {
        foreach ($this->channels as $implementation) {
            if ($implementation->supports($channel->value)) {
                return $implementation;
            }
        }

        throw NotificationException::channelNotFound($channel->value);
    }
}
