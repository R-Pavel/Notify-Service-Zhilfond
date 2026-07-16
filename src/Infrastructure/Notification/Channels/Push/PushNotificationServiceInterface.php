<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels\Push;

interface PushNotificationServiceInterface
{
    public function send(
        string $deviceToken,
        string $title,
        string $body,
        array $data = [],
    ): void;
}
