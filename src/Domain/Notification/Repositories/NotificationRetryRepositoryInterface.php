<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Repositories;

use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Models\NotificationRetry;

interface NotificationRetryRepositoryInterface
{
    public function create(array $data): NotificationRetry;

    public function findByNotification(Notification $notification): array;

    public function findExpired(int $limit = 100): array;

    public function markAsExecuted(NotificationRetry $retry): void;
}
