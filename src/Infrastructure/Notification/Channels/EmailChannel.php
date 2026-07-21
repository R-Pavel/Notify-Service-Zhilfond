<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Illuminate\Mail\Mailer;
use Src\Domain\Notification\Models\Notification;

class EmailChannel implements ChannelInterface
{
    public function __construct(
        private readonly Mailer $mailer,
    ) {}

    public function send(Notification $notification): ?string
    {
        $this->mailer->raw($notification->text, function ($message) use ($notification) {
            $message->to($notification->user->email)
                ->subject('Notification');
        });

        return null;
    }

    public function supports(string $channel): bool
    {
        return $channel === 'email';
    }
}
