<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels\Email;

use Illuminate\Mail\Mailer;
use Src\Domain\Notification\Models\Notification;
use Src\Infrastructure\Notification\Channels\NotificationChannelInterface;

class EmailChannel implements NotificationChannelInterface
{
    public function __construct(
        private readonly Mailer $mailer,
    ) {}

    public function send(Notification $notification): void
    {
        $payload = $notification->payload;

        $this->mailer->raw($payload['body'] ?? '', function ($message) use ($notification, $payload) {
            $message->to($notification->recipient)
                ->subject($payload['subject'] ?? 'Notification');
        });
    }

    public function supports(string $channel): bool
    {
        return $channel === 'email';
    }
}
