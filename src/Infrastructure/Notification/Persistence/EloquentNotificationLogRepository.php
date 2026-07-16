<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Persistence;

use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Models\NotificationLog;
use Src\Domain\Notification\Repositories\NotificationLogRepositoryInterface;

class EloquentNotificationLogRepository implements NotificationLogRepositoryInterface
{
    public function __construct(
        private readonly NotificationLog $model,
    ) {}

    public function create(array $data): NotificationLog
    {
        return $this->model->create($data);
    }

    public function findByNotification(Notification $notification): array
    {
        return $this->model->where('notification_id', $notification->id)
            ->orderBy('attempt', 'desc')
            ->get()
            ->all();
    }

    public function getAttemptCount(Notification $notification): int
    {
        return $this->model->where('notification_id', $notification->id)->count();
    }
}
