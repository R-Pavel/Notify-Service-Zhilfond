<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels\Push;

use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\NotificationChannelInterface;

class PushChannel implements NotificationChannelInterface
{
    public function __construct(
        private readonly PushNotificationServiceInterface $service,
    ) {}

    public function send(Notification $notification): void
    {
        $payload = $notification->payload;

        $this->service->send(
            deviceToken: $notification->recipient_identifier,
            title: $payload['subject'] ?? '',
            body: $payload['body'] ?? '',
            data: $payload['data'] ?? [],
        );
    }

    public function supports(string $channel): bool
    {
        return $channel === 'push';
    }
}
