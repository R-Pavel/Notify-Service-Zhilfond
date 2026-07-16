<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Events;

use Src\Domain\Notification\Models\Notification;

class NotificationDeadLettered
{
    public function __construct(
        public readonly Notification $notification,
        public readonly string $reason,
    ) {}
}
