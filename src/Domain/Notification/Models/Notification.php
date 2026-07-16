<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationPriority;
use Src\Domain\Notification\Enums\NotificationStatus;

class Notification extends Model
{
    protected $fillable = [
        'type',
        'channel',
        'recipient',
        'recipient_identifier',
        'payload',
        'status',
        'priority',
        'scheduled_at',
        'sent_at',
        'delivered_at',
        'failed_at',
        'attempts',
        'max_attempts',
        'last_error',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'channel' => NotificationChannel::class,
            'status' => NotificationStatus::class,
            'priority' => NotificationPriority::class,
            'payload' => 'array',
            'metadata' => 'array',
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
            'delivered_at' => 'datetime',
            'failed_at' => 'datetime',
            'attempts' => 'integer',
            'max_attempts' => 'integer',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function retries(): HasMany
    {
        return $this->hasMany(NotificationRetry::class);
    }

    public function markAsProcessing(): void
    {
        $this->update(['status' => NotificationStatus::Processing]);
    }

    public function markAsSent(): void
    {
        $this->update([
            'status' => NotificationStatus::Sent,
            'sent_at' => now(),
            'attempts' => $this->attempts + 1,
        ]);
    }

    public function markAsDelivered(): void
    {
        $this->update([
            'status' => NotificationStatus::Delivered,
            'delivered_at' => now(),
        ]);
    }

    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => NotificationStatus::Failed,
            'failed_at' => now(),
            'last_error' => $error,
            'attempts' => $this->attempts + 1,
        ]);
    }

    public function markAsRetrying(): void
    {
        $this->update(['status' => NotificationStatus::Retrying]);
    }

    public function markAsDeadLettered(): void
    {
        $this->update(['status' => NotificationStatus::DeadLettered]);
    }

    public function incrementAttempts(): void
    {
        $this->increment('attempts');
    }

    public function hasExceededMaxAttempts(): bool
    {
        return $this->attempts >= $this->max_attempts;
    }

    public function scopePending($query)
    {
        return $query->where('status', NotificationStatus::Pending);
    }

    public function scopeForChannel($query, NotificationChannel $channel)
    {
        return $query->where('channel', $channel);
    }
}
