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
}
