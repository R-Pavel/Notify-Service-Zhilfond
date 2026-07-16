<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Events\NotificationDeadLettered;
use Src\Domain\Notification\Events\NotificationFailed;
use Src\Domain\Notification\Events\NotificationSent;
use Src\Domain\Notification\Exceptions\NotificationException;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Notification\Repositories\NotificationRepositoryInterface;
use Src\Infrastructure\Notification\Channels\ChannelFactory;
use Src\Infrastructure\Notification\Retry\NotificationRetryService;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries;

    public int $timeout = 60;

    public int $backoff = 30;

    public function __construct(
        public readonly int $notificationId,
    ) {}

    public function handle(
        NotificationRepositoryInterface $repository,
        ChannelFactory $channelFactory,
        NotificationRetryService $retryService,
    ): void {
        $notification = $repository->findById($this->notificationId);

        if (!$notification) {
            return;
        }

        if ($notification->status->isTerminal() && $notification->status !== NotificationStatus::Retrying) {
            return;
        }

        $repository->markAsProcessing($notification);

        try {
            $channel = $channelFactory->resolve($notification->channel);
            $channel->send($notification);

            $repository->markAsSent($notification);
            event(new NotificationSent($notification));
        } catch (\Throwable $e) {
            $repository->markAsFailed($notification, $e->getMessage());

            event(new NotificationFailed($notification, $e->getMessage()));

            if ($notification->hasExceededMaxAttempts()) {
                $repository->markAsDeadLettered($notification);
                event(new NotificationDeadLettered($notification, $e->getMessage()));
                return;
            }

            $retryService->scheduleRetry(
                $notification->id,
                $notification->attempts,
                $this->calculateRetryTime($notification),
            );

            $notification->markAsRetrying();
        }
    }

    public function failed(\Throwable $exception): void
    {
        $repository = app(NotificationRepositoryInterface::class);
        $notification = $repository->findById($this->notificationId);

        if ($notification) {
            $repository->markAsFailed($notification, $exception->getMessage());
            event(new NotificationFailed($notification, $exception->getMessage()));
        }
    }

    private function calculateRetryTime(Notification $notification): \DateTimeImmutable
    {
        $delaySeconds = (int) (30 * pow(2, $notification->attempts));

        $maxDelay = 3600;
        $delaySeconds = min($delaySeconds, $maxDelay);

        return new \DateTimeImmutable("+{$delaySeconds} seconds");
    }
}
