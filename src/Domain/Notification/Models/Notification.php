<?php

declare(strict_types=1);

namespace Src\Domain\Notification\Models;

use App\Models\User;
use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
 * @property-read User|null $user
 *
 * @method static Builder pending()
 * @method static Builder forChannel(NotificationChannel $channel)
 * @method static Builder forUser(int $userId)
 * @method static Builder query()
 * @method static \Src\Domain\Notification\Models\Notification|null find(int $id)
 * @method static \Src\Domain\Notification\Models\Notification create(array $attributes)
 */
class Notification extends Model
{
    use HasFactory;

    protected static function newFactory(): NotificationFactory
    {
        return NotificationFactory::new();
    }

    protected $fillable = [
        'user_id',
        'channel',
        'status',
        'text',
        'external_id',
        'error_message',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'channel' => NotificationChannel::class,
            'status' => NotificationStatus::class,
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsSent(?string $externalId = null): void
    {
        $this->update([
            'status' => NotificationStatus::Sent,
            'external_id' => $externalId,
            'delivered_at' => now(),
        ]);
    }

    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => NotificationStatus::Failed,
            'error_message' => $error,
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', NotificationStatus::Pending);
    }

    public function scopeForChannel($query, NotificationChannel $channel)
    {
        return $query->where('channel', $channel);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
