<?php

declare(strict_types=1);

namespace Src\Infrastructure\Notification\Channels;

use Src\Domain\Notification\Models\Notification;

class TelegramChannel implements ChannelInterface
{
    public function send(Notification $notification): ?string
    {
        $chatId = $notification->external_id;

        // TODO: implement Telegram Bot API call
        // $url = "https://api.telegram.org/bot{config('services.telegram.bot_token')}/sendMessage";
        // body: { chat_id: $chatId, text: $notification->text }

        $messageId = (string) fake()->randomNumber(8);

        return $messageId;
    }
}
