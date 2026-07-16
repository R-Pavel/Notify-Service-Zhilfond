<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Application\Notification\DTOs\NotificationResultDTO;
use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Events\NotificationCreated;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;
use Src\Infrastructure\Notification\Queue\SendNotificationJob;

class NotificationDispatcherService implements NotificationDispatcherInterface
{
    public function __construct(
        private readonly NotificationRepositoryInterface $repository,
    ) {}

    public function dispatch(SendNotificationDTO $dto): NotificationResultDTO
    {
        $notification = new Notification([
            'type' => $dto->type,
            'channel' => $dto->channel,
            'recipient' => $dto->recipient,
            'recipient_identifier' => $dto->recipientIdentifier,
            'payload' => [
                'subject' => $dto->subject,
                'body' => $dto->body,
                'data' => $dto->data,
                'template' => $dto->template,
                'attachments' => $dto->attachments,
            ],
            'status' => NotificationStatus::Pending,
            'priority' => $dto->priority,
            'scheduled_at' => $dto->scheduledAt,
            'metadata' => $dto->metadata,
            'attempts' => 0,
            'max_attempts' => $dto->priority->maxRetries(),
        ]);

        $notification = $this->repository->save($notification);

        event(new NotificationCreated($notification));

        $job = new SendNotificationJob($notification->id);
        $job->onQueue($dto->priority->queueName());

        if ($dto->scheduledAt) {
            dispatch($job)->delay(now()->parse($dto->scheduledAt));
        } else {
            dispatch($job);
        }

        return NotificationResultDTO::queued($notification->id);
    }
}
