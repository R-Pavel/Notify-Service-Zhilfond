<?php

declare(strict_types=1);

namespace Src\Domain\Report\Models;

use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Src\Domain\Report\Enums\ReportStatus;

/**
 * @property int $id
 * @property ReportStatus $status
 * @property string $type
 * @property array<string, mixed>|null $filters
 * @property string|null $file_path
 * @property string|null $file_name
 * @property string|null $error_message
 * @property Carbon|null $generated_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @method static Builder pending()
 * @method static Builder query()
 * @method static \Src\Domain\Report\Models\Report|null find(int $id)
 * @method static \Src\Domain\Report\Models\Report create(array $attributes)
 */
class Report extends Model
{
    use HasFactory;

    protected static function newFactory(): ReportFactory
    {
        return ReportFactory::new();
    }

    protected $fillable = [
        'status',
        'type',
        'filters',
        'file_path',
        'file_name',
        'error_message',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'filters' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function markAsProcessing(): void
    {
        $this->update(['status' => ReportStatus::Processing]);
    }

    public function markAsCompleted(string $filePath, string $fileName): void
    {
        $this->update([
            'status' => ReportStatus::Completed,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'generated_at' => now(),
        ]);
    }

    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => ReportStatus::Failed,
            'error_message' => $error,
        ]);
    }

    public function scopePending($query)
    {
        return $query->where('status', ReportStatus::Pending);
    }
}
