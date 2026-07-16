<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Retry;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\Services\NotificationRetryServiceInterface;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;
use Src\Domain\Notification\Repositories\NotificationRetryRepositoryInterface;
use Src\Infrastructure\Notification\Queue\SendNotificationJob;

class NotificationRetryService implements NotificationRetryServiceInterface
{
    public function __construct(
        private readonly NotificationRepositoryInterface $repository,
        private readonly NotificationRetryRepositoryInterface $retryRepository,
    ) {}

    public function retry(int $notificationId): NotificationResultDTO
    {
        $notification = $this->repository->findById($notificationId);

        if (!$notification) {
            return NotificationResultDTO::failed($notificationId, 'Notification not found');
        }

        if (!$notification->status->canRetry()) {
            return NotificationResultDTO::failed($notificationId, 'Notification cannot be retried');
        }

        if ($notification->hasExceededMaxAttempts()) {
            $this->repository->markAsDeadLettered($notification);
            return NotificationResultDTO::failed($notificationId, 'Max attempts exceeded');
        }

        $this->repository->markAsProcessing($notification);

        $job = new SendNotificationJob($notification->id);
        $job->onQueue($notification->priority->queueName());
        dispatch($job);

        return NotificationResultDTO::queued($notification->id);
    }

    public function retryAllFailed(): int
    {
        $failedNotifications = $this->repository->findFailed(1000);
        $retriedCount = 0;

        foreach ($failedNotifications as $notification) {
            if (!$notification->hasExceededMaxAttempts()) {
                $this->retry($notification->id);
                $retriedCount++;
            }
        }

        return $retriedCount;
    }

    public function scheduleRetry(int $notificationId, int $attempt, \DateTimeImmutable $retryAfter): void
    {
        $notification = $this->repository->findById($notificationId);

        if (!$notification) {
            return;
        }

        $this->retryRepository->create([
            'notification_id' => $notificationId,
            'attempt' => $attempt + 1,
            'retry_after' => $retryAfter,
            'status' => 'pending',
            'scheduled_at' => $retryAfter,
        ]);

        $this->repository->incrementAttempts($notification);
    }

    public function processExpiredRetries(): void
    {
        $expiredRetries = $this->retryRepository->findExpired(100);

        foreach ($expiredRetries as $retry) {
            $this->retry($retry->notification_id);
            $this->retryRepository->markAsExecuted($retry);
        }
    }
}
