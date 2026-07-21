<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;

class UserNotificationHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $channels = implode(',', array_column(NotificationChannel::cases(), 'value'));
        $statuses = implode(',', array_column(NotificationStatus::cases(), 'value'));

        return [
            'status' => ['nullable', 'string', "in:{$statuses}"],
            'channel' => ['nullable', 'string', "in:{$channels}"],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
