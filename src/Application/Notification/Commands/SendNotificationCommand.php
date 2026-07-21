<?php

declare(strict_types=1);

namespace Src\Application\Notification\Commands;

use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Application\Notification\Services\NotificationDispatcherInterface;
use Src\Domain\Notification\Models\Notification;

class SendNotificationCommand
{
    public function __construct(
        private readonly NotificationDispatcherInterface $dispatcher,
    ) {}

    public function execute(SendNotificationDTO $dto): Notification
    {
        return $this->dispatcher->dispatch($dto);
    }
}
