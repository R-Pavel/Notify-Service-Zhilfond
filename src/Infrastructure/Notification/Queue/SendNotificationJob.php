<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Src\Domain\Notification\Models\Notification;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public function __construct(
        public readonly int $notificationId,
    ) {}

    public function handle(): void
    {
        $notification = Notification::find($this->notificationId);

        if (!$notification || !$notification->status->isActive()) {
            return;
        }

        try {
            $externalId = $this->sendViaChannel($notification);

            $notification->markAsSent($externalId);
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

    private function sendViaChannel(Notification $notification): ?string
    {
        return match ($notification->channel) {
            \Src\Domain\Notification\Enums\NotificationChannel::Email => $this->sendEmail($notification),
            \Src\Domain\Notification\Enums\NotificationChannel::Telegram => $this->sendTelegram($notification),
        };
    }

    private function sendEmail(Notification $notification): ?string
    {
        // TODO: implement email sending via mailer
        return null;
    }

    private function sendTelegram(Notification $notification): ?string
    {
        // TODO: implement Telegram API call
        return null;
    }
}
