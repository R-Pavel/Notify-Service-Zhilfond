<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Src\Application\Notification\Services\NotificationService;
use Src\Domain\Notification\Models\Notification;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 60;

    /** @var int[] Seconds between retries: 30, 60, 120, 240, 480 */
    public array $backoff = [30, 60, 120, 240, 480];

    public function __construct(
        public readonly int $notificationId,
    ) {}

    public function handle(NotificationService $service): void
    {
        $notification = Notification::find($this->notificationId);

        if (! $notification) {
            Log::channel('notifications')->warning('Notification not found', [
                'id' => $this->notificationId,
            ]);

            return;
        }

        if (! $notification->status->isActive()) {
            Log::channel('notifications')->info('Notification already processed', [
                'id' => $notification->id,
                'status' => $notification->status->value,
            ]);

            return;
        }

        $service->send($notification);

        Log::channel('notifications')->info('Notification sent', [
            'id' => $notification->id,
            'channel' => $notification->channel->value,
            'attempt' => $this->attempts(),
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        $notification = Notification::find($this->notificationId);

        if (! $notification) {
            return;
        }

        $notification->markAsFailed($exception->getMessage());

        Log::channel('notifications')->error('Notification permanently failed', [
            'id' => $notification->id,
            'channel' => $notification->channel->value,
            'user_id' => $notification->user_id,
            'attempts' => $this->attempts(),
            'error' => $exception->getMessage(),
        ]);
    }
}
