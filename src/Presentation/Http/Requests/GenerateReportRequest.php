<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:255'],
            'filters' => ['nullable', 'array'],
            'filters.status' => ['nullable', 'string', 'in:pending,sent,failed'],
            'filters.channel' => ['nullable', 'string', 'in:email,telegram'],
            'filters.user_id' => ['nullable', 'integer', 'exists:users,id'],
            'filters.date_from' => ['nullable', 'date'],
            'filters.date_to' => ['nullable', 'date', 'after_or_equal:filters.date_from'],
        ];
    }
}
