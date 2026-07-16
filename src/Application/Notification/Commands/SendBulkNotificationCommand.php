<?php

declare(strict_types=1);

namespace Src\Application\Notification\Commands;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Application\Notification\Services\NotificationDispatcherInterface;

class SendBulkNotificationCommand
{
    public function __construct(
        private readonly NotificationDispatcherInterface $dispatcher,
    ) {}

    /** @param SendNotificationDTO[] $dtos */
    public function execute(array $dtos): array
    {
        $results = [];

        foreach ($dtos as $dto) {
            $results[] = $this->dispatcher->dispatch($dto);
        }

        return $results;
    }
}
