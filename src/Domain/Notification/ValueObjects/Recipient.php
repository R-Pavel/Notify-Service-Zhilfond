<?php

declare(strict_types=1);

namespace Src\Domain\Notification\ValueObjects;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Exceptions\NotificationException;

class Recipient
{
    private function __construct(
        public readonly string $address,
        public readonly NotificationChannel $channel,
        public readonly array $metadata,
    ) {}

    public static function email(string $address, array $metadata = []): static
    {
        self::validateEmail($address);

        return new self($address, NotificationChannel::Email, $metadata);
    }

    public static function sms(string $phoneNumber, array $metadata = []): static
    {
        self::validatePhoneNumber($phoneNumber);

        return new self($phoneNumber, NotificationChannel::Sms, $metadata);
    }

    public static function push(string $deviceToken, array $metadata = []): static
    {
        if (empty($deviceToken)) {
            throw NotificationException::invalidRecipient($deviceToken);
        }

        return new self($deviceToken, NotificationChannel::Push, $metadata);
    }

    private static function validateEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw NotificationException::invalidRecipient($email);
        }
    }

    private static function validatePhoneNumber(string $phone): void
    {
        if (!preg_match('/^\+?[1-9]\d{1,14}$/', $phone)) {
            throw NotificationException::invalidRecipient($phone);
        }
    }
}
