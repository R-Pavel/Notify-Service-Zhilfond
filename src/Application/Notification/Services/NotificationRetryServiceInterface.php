<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Application\Notification\DTOs\NotificationResultDTO;

interface NotificationRetryServiceInterface
{
    public function retry(int $notificationId): NotificationResultDTO;

    public function retryAllFailed(): int;

    public function scheduleRetry(int $notificationId, int $attempt, \DateTimeImmutable $retryAfter): void;
}
