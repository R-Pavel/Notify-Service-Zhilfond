<?php

declare(strict_types=1);

namespace Src\Application\Notification\Services;

use Src\Application\Notification\DTOs\SendNotificationDTO;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Queue\SendNotificationJob;

class NotificationDispatcherService implements NotificationDispatcherInterface
{
    public function dispatch(SendNotificationDTO $dto): Notification
    {
        $notification = Notification::create([
            'user_id' => $dto->userId,
            'channel' => $dto->channel,
            'status' => NotificationStatus::Pending,
            'text' => $dto->text,
        ]);

        dispatch(new SendNotificationJob($notification->id));

        return $notification;
    }
}
