<?php

declare(strict_types=1);

namespace Src\Application\Notification\DTOs;

use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationPriority;

class SendNotificationDTO
{
    public function __construct(
        public readonly string $type,
        public readonly NotificationChannel $channel,
        public readonly string $recipient,
        public readonly string $recipientIdentifier,
        public readonly string $subject,
        public readonly string $body,
        public readonly array $data = [],
        public readonly ?string $template = null,
        public readonly array $attachments = [],
        public readonly NotificationPriority $priority = NotificationPriority::Normal,
        public readonly ?string $scheduledAt = null,
        public readonly array $metadata = [],
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            type: $data['type'] ?? 'generic',
            channel: NotificationChannel::from($data['channel'] ?? 'email'),
            recipient: $data['recipient'] ?? '',
            recipientIdentifier: $data['recipient_identifier'] ?? '',
            subject: $data['subject'] ?? '',
            body: $data['body'] ?? '',
            data: $data['data'] ?? [],
            template: $data['template'] ?? null,
            attachments: $data['attachments'] ?? [],
            priority: NotificationPriority::from($data['priority'] ?? 1),
            scheduledAt: $data['scheduled_at'] ?? null,
            metadata: $data['metadata'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'channel' => $this->channel->value,
            'recipient' => $this->recipient,
            'recipient_identifier' => $this->recipientIdentifier,
            'subject' => $this->subject,
            'body' => $this->body,
            'data' => $this->data,
            'template' => $this->template,
            'attachments' => $this->attachments,
            'priority' => $this->priority->value,
            'scheduled_at' => $this->scheduledAt,
            'metadata' => $this->metadata,
        ];
    }
}
