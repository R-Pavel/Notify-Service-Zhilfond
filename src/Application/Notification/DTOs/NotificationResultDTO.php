<?php

declare(strict_types=1);

namespace Src\Application\Notification\DTOs;

use Src\Domain\Notification\Enums\NotificationStatus;

class NotificationResultDTO
{
    private function __construct(
        public readonly int $id,
        public readonly NotificationStatus $status,
        public readonly ?string $error = null,
    ) {}

    public static function success(int $id): static
    {
        return new self($id, NotificationStatus::Sent);
    }

    public static function queued(int $id): static
    {
        return new self($id, NotificationStatus::Pending);
    }

    public static function failed(int $id, string $error): static
    {
        return new self($id, NotificationStatus::Failed, $error);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'error' => $this->error,
        ];
    }
}
