<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Persistence;

use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Models\NotificationRetry;
use Src\Domain\Notification\Repositories\NotificationRetryRepositoryInterface;

class EloquentNotificationRetryRepository implements NotificationRetryRepositoryInterface
{
    public function __construct(
        private readonly NotificationRetry $model,
    ) {}

    public function create(array $data): NotificationRetry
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

    public function findExpired(int $limit = 100): array
    {
        return $this->model->where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at', 'asc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function markAsExecuted(NotificationRetry $retry): void
    {
        $retry->update([
            'status' => 'executed',
            'executed_at' => now(),
        ]);
    }
}
