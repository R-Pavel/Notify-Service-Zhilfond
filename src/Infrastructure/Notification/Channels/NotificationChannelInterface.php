<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Models\Notification;

interface NotificationChannelInterface
{
    public function send(Notification $notification): void;

    public function supports(string $channel): bool;
}
