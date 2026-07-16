<?php

declare(strict_types=1);

namespace Src\Application\Notification\Commands;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Application\Notification\Services\NotificationDispatcherInterface;

class SendNotificationCommand
{
    public function __construct(
        private readonly NotificationDispatcherInterface $dispatcher,
    ) {}

    public function execute(SendNotificationDTO $dto): NotificationResultDTO
    {
        return $this->dispatcher->dispatch($dto);
    }
}
