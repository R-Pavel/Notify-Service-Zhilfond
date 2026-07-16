<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Enums;

enum NotificationStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Sent = 'sent';
    case Delivered = 'delivered';
    case Failed = 'failed';
    case Retrying = 'retrying';
    case DeadLettered = 'dead_lettered';

    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Processing, self::Retrying]);
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Sent, self::Delivered, self::Failed, self::DeadLettered]);
    }

    public function canRetry(): bool
    {
        return in_array($this, [self::Failed, self::Retrying]);
    }
}
