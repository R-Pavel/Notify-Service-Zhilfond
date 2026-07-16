<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\DTOs\SendNotificationDTO;

interface NotificationDispatcherInterface
{
    public function dispatch(SendNotificationDTO $dto): NotificationResultDTO;
}
