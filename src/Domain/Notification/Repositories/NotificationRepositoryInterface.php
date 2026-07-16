<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Repositories;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;

interface NotificationRepositoryInterface
{
    public function findById(int $id): ?Notification;

    public function save(Notification $notification): Notification;

    public function findPending(int $limit = 100): array;

    public function findFailed(int $limit = 100): array;

    public function findByStatus(NotificationStatus $status, int $limit = 100): array;

    public function findByChannel(NotificationChannel $channel, int $limit = 100): array;

    public function findExpiredRetryable(int $limit = 100): array;

    public function markAsProcessing(Notification $notification): void;

    public function markAsSent(Notification $notification): void;

    public function markAsDelivered(Notification $notification): void;

    public function markAsFailed(Notification $notification, string $error): void;

    public function markAsDeadLettered(Notification $notification): void;

    public function incrementAttempts(Notification $notification): void;
}
