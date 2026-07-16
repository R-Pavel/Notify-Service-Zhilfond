<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Src\Infrastructure\Notification\Retry\NotificationRetryService;

class ProcessRetriesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $timeout = 120;

    public function handle(NotificationRetryService $retryService): void
    {
        $retryService->processExpiredRetries();
    }
}
