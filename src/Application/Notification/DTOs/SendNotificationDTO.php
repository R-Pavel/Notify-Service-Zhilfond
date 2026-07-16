<?php

declare(strict_types=1);

namespace Src\Application\Notification\DTOs;

use Src\Domain\Notification\Enums\NotificationChannel;

class SendNotificationDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly NotificationChannel $channel,
        public readonly string $text,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            userId: (int) $data['user_id'],
            channel: NotificationChannel::from($data['channel'] ?? 'email'),
            text: $data['text'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'channel' => $this->channel->value,
            'text' => $this->text,
        ];
    }
}
