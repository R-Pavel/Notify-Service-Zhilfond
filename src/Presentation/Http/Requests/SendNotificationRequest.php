<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationPriority;

class SendNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:255'],
            'channel' => ['required', 'string', 'in:' . implode(',', array_column(NotificationChannel::cases(), 'value'))],
            'recipient' => ['required', 'string', 'max:255'],
            'recipient_identifier' => ['required', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'data' => ['sometimes', 'array'],
            'template' => ['nullable', 'string', 'max:255'],
            'attachments' => ['sometimes', 'array'],
            'priority' => ['sometimes', 'integer', 'in:' . implode(',', array_column(NotificationPriority::cases(), 'value'))],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'metadata' => ['sometimes', 'array'],
        ];
    }
}
