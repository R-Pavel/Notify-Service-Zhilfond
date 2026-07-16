<?php

declare(strict_types=1);

namespace Src\Application\Notification\Queries;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;

class ListNotificationsQuery
{
    public function __construct(
        private readonly NotificationRepositoryInterface $repository,
    ) {}

    /** @return Notification[] */
    public function execute(
        ?NotificationStatus $status = null,
        ?NotificationChannel $channel = null,
        int $limit = 50,
    ): array {
        if ($status) {
            return $this->repository->findByStatus($status, $limit);
        }

        if ($channel) {
            return $this->repository->findByChannel($channel, $limit);
        }

        return $this->repository->findPending($limit);
    }
}
