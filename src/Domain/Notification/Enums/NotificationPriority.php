<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Enums;

enum NotificationPriority: int
{
    case Low = 0;
    case Normal = 1;
    case High = 2;
    case Critical = 3;

    public function queueName(): string
    {
        return match ($this) {
            self::Low => 'notifications-low',
            self::Normal => 'notifications',
            self::High => 'notifications-high',
            self::Critical => 'notifications-critical',
        };
    }

    public function maxRetries(): int
    {
        return match ($this) {
            self::Low => 3,
            self::Normal => 5,
            self::High => 7,
            self::Critical => 10,
        };
    }
}
