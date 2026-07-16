<?php

declare(strict_types=1);

namespace Src\Application\Notification\Commands;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\Services\NotificationRetryServiceInterface;

class RetryNotificationCommand
{
    public function __construct(
        private readonly NotificationRetryServiceInterface $retryService,
    ) {}

    public function execute(int $notificationId): NotificationResultDTO
    {
        return $this->retryService->retry($notificationId);
    }
}
