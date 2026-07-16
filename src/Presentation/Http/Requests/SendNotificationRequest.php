<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Src\Domain\Notification\Enums\NotificationChannel;

class SendNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'channel' => ['required', 'string', 'in:' . implode(',', array_column(NotificationChannel::cases(), 'value'))],
            'text' => ['required', 'string', 'max:500'],
        ];
    }
}
