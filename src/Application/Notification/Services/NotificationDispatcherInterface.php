<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Domain\Notification\Models\Notification;

interface NotificationDispatcherInterface
{
    public function dispatch(SendNotificationDTO $dto): Notification;
}
