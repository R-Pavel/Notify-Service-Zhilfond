<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Application\Notification\Services\NotificationService;
use Src\Domain\Notification\Models\Notification;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public readonly int $notificationId,
    ) {}

    public function handle(NotificationService $service): void
    {
        $notification = Notification::find($this->notificationId);

        if (!$notification || !$notification->status->isActive()) {
            return;
        }

        try {
            $service->send($notification);
        } catch (\Throwable $e) {
            $notification->markAsFailed($e->getMessage());
        }
    }

    public function failed(\Throwable $exception): void
    {
        $notification = Notification::find($this->notificationId);

        if ($notification) {
            $notification->markAsFailed($exception->getMessage());
        }
    }
}
