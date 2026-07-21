<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\ChannelFactory;

class NotificationService
{
    public function __construct(
        private readonly ChannelFactory $factory,
    ) {}

    public function send(Notification $notification): void
    {
        $channel = $this->factory->resolve($notification->channel);

        $externalId = $channel->send($notification);

        $notification->markAsSent($externalId);
    }
}
