<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels\Sms;

use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\NotificationChannelInterface;

class SmsChannel implements NotificationChannelInterface
{
    public function __construct(
        private readonly SmsGatewayInterface $gateway,
    ) {}

    public function send(Notification $notification): void
    {
        $payload = $notification->payload;

        $this->gateway->send(
            to: $notification->recipient,
            message: $payload['body'] ?? '',
        );
    }

    public function supports(string $channel): bool
    {
        return $channel === 'sms';
    }
}
