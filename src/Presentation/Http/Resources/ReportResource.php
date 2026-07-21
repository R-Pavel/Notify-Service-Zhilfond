<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Src\Domain\Report\Enums\ReportStatus;

/**
 * @property int $id
 * @property ReportStatus $status
 * @property string $type
 * @property array<string, mixed>|null $filters
 * @property string|null $file_name
 * @property string|null $error_message
 * @property Carbon|null $generated_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'type' => $this->type,
            'filters' => $this->filters,
            'file_name' => $this->file_name,
            'error_message' => $this->error_message,
            'generated_at' => $this->generated_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
