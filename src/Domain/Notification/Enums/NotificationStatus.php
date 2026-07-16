<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Enums;

enum NotificationStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Sent => 'Sent',
            self::Failed => 'Failed',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Pending;
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Sent, self::Failed]);
    }

    public function canRetry(): bool
    {
        return $this === self::Failed;
    }
}
