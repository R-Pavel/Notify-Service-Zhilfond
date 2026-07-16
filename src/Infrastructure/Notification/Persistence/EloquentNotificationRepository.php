<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Persistence;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;

class EloquentNotificationRepository implements NotificationRepositoryInterface
{
    public function __construct(
        private readonly Notification $model,
    ) {}

    public function findById(int $id): ?Notification
    {
        return $this->model->find($id);
    }

    public function save(Notification $notification): Notification
    {
        $notification->save();

        return $notification;
    }

    public function findPending(int $limit = 100): array
    {
        return $this->model->pending()
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function findFailed(int $limit = 100): array
    {
        return $this->model->where('status', NotificationStatus::Failed)
            ->orderBy('failed_at', 'asc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function findByStatus(NotificationStatus $status, int $limit = 100): array
    {
        return $this->model->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function findByChannel(NotificationChannel $channel, int $limit = 100): array
    {
        return $this->model->forChannel($channel)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function findExpiredRetryable(int $limit = 100): array
    {
        return $this->model->where('status', NotificationStatus::Retrying)
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at', 'asc')
            ->limit($limit)
            ->get()
            ->all();
    }

    public function markAsProcessing(Notification $notification): void
    {
        $notification->markAsProcessing();
    }

    public function markAsSent(Notification $notification): void
    {
        $notification->markAsSent();
    }

    public function markAsDelivered(Notification $notification): void
    {
        $notification->markAsDelivered();
    }

    public function markAsFailed(Notification $notification, string $error): void
    {
        $notification->markAsFailed($error);
    }

    public function markAsDeadLettered(Notification $notification): void
    {
        $notification->markAsDeadLettered();
    }

    public function incrementAttempts(Notification $notification): void
    {
        $notification->incrementAttempts();
    }
}
