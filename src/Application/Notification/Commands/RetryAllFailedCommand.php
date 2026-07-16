<?php

declare(strict_types=1);

namespace Src\Application\Notification\Commands;

use Src\Application\Notification\Services\NotificationRetryServiceInterface;

class RetryAllFailedCommand
{
    public function __construct(
        private readonly NotificationRetryServiceInterface $retryService,
    ) {}

    public function execute(): int
    {
        return $this->retryService->retryAllFailed();
    }
}
