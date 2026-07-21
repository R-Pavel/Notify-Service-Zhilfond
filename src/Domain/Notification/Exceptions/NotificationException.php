<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Exceptions;

use RuntimeException;

class NotificationException extends RuntimeException
{
    public static function channelNotFound(string $channel): self
    {
        return new self("Notification channel [{$channel}] not found.");
    }
}
