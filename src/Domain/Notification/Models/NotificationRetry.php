<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationRetry extends Model
{
    protected $fillable = [
        'notification_id',
        'attempt',
        'retry_after',
        'status',
        'error_message',
        'scheduled_at',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'attempt' => 'integer',
            'retry_after' => 'datetime',
            'scheduled_at' => 'datetime',
            'executed_at' => 'datetime',
        ];
    }

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class);
    }
}
