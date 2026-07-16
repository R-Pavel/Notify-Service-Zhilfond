<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Repositories;

use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Models\NotificationLog;

interface NotificationLogRepositoryInterface
{
    public function create(array $data): NotificationLog;

    public function findByNotification(Notification $notification): array;

    public function getAttemptCount(Notification $notification): int;
}
