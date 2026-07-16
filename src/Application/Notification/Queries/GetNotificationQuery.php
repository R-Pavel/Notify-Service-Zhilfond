<?php

declare(strict_types=1);

namespace Src\Application\Notification\Queries;

use Src\Domain\Notification\Exceptions\NotificationException;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;

class GetNotificationQuery
{
    public function __construct(
        private readonly NotificationRepositoryInterface $repository,
    ) {}

    public function execute(int $id): Notification
    {
        $notification = $this->repository->findById($id);

        if (!$notification) {
            throw NotificationException::notificationNotFound($id);
        }

        return $notification;
    }
}
