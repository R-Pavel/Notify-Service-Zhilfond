<?php

declare(strict_types=1);

namespace Src\Domain\Notification\ValueObjects;

class NotificationPayload
{
    private function __construct(
        public readonly string $subject,
        public readonly string $body,
        public readonly array $data,
        public readonly ?string $template,
        public readonly array $attachments,
    ) {}

    public static function make(
        string $subject,
        string $body,
        array $data = [],
        ?string $template = null,
        array $attachments = [],
    ): static {
        return new self($subject, $body, $data, $template, $attachments);
    }

    public static function simple(string $subject, string $body): static
    {
        return new self($subject, $body, [], null, []);
    }

    public static function fromArray(array $payload): static
    {
        return new self(
            subject: $payload['subject'] ?? '',
            body: $payload['body'] ?? '',
            data: $payload['data'] ?? [],
            template: $payload['template'] ?? null,
            attachments: $payload['attachments'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'subject' => $this->subject,
            'body' => $this->body,
            'data' => $this->data,
            'template' => $this->template,
            'attachments' => $this->attachments,
        ];
    }
}
