<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Exceptions;

use RuntimeException;

class NotificationException extends RuntimeException
{
    public static function channelNotFound(string $channel): static
    {
        return new static("Notification channel [{$channel}] not found.");
    }

    public static function invalidRecipient(string $recipient): static
    {
        return new static("Invalid recipient: [{$recipient}].");
    }

    public static function maxAttemptsExceeded(int $id): static
    {
        return new static("Notification [{$id}] has exceeded maximum retry attempts.");
    }

    public static function notificationNotFound(int $id): static
    {
        return new static("Notification [{$id}] not found.");
    }

    public static function channelDeliveryFailed(string $channel, string $reason): static
    {
        return new static("Failed to deliver via [{$channel}]: {$reason}");
    }
}
