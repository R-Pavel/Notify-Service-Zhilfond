<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;

/**
 * @property int $id
 * @property int $user_id
 * @property NotificationChannel $channel
 * @property NotificationStatus $status
 * @property string $text
 * @property string|null $external_id
 * @property string|null $error_message
 * @property Carbon|null $delivered_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class NotificationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'channel' => $this->channel->value,
            'status' => $this->status->value,
            'text' => $this->text,
            'external_id' => $this->external_id,
            'error_message' => $this->error_message,
            'delivered_at' => $this->delivered_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
