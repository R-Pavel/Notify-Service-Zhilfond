<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendBulkNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notifications' => ['required', 'array', 'min:1', 'max:100'],
            'notifications.*.type' => ['required', 'string', 'max:255'],
            'notifications.*.channel' => ['required', 'string', 'in:email,sms,push'],
            'notifications.*.recipient' => ['required', 'string', 'max:255'],
            'notifications.*.recipient_identifier' => ['required', 'string', 'max:255'],
            'notifications.*.subject' => ['required', 'string', 'max:255'],
            'notifications.*.body' => ['required', 'string'],
            'notifications.*.data' => ['sometimes', 'array'],
            'notifications.*.priority' => ['sometimes', 'integer', 'in:0,1,2,3'],
            'notifications.*.scheduled_at' => ['nullable', 'date', 'after:now'],
        ];
    }
}
