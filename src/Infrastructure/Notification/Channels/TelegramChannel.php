<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Models\Notification;

class TelegramChannel implements ChannelInterface
{
    public function __construct(
        private readonly string $botToken,
    ) {}

    public function send(Notification $notification): ?string
    {
        $chatId = $notification->external_id;

        // TODO: implement Telegram Bot API call
        // POST https://api.telegram.org/bot{token}/sendMessage
        // body: { chat_id, text }

        $messageId = (string) fake()->randomNumber(8);

        return $messageId;
    }

    public function supports(string $channel): bool
    {
        return $channel === 'telegram';
    }
}
