<?php

declare(strict_types=1);

namespace Src\Infrastructure\Report\Queue;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Notification\Enums\NotificationChannel;
use Src\Domain\Notification\Enums\NotificationStatus;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Report\Models\Report;

class GenerateNotificationReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public readonly int $reportId,
    ) {}

    public function handle(): void
    {
        $report = Report::find($this->reportId);

        if (! $report || ! $report->status->isActive()) {
            return;
        }

        $report->markAsProcessing();

        try {
            $query = Notification::query();

            $this->applyFilters($query, $report->filters);

            $notifications = $query->orderByDesc('created_at')->get();

            $fileName = 'notification_report_' . $report->id . '_' . now()->format('Y_m_d_His') . '.csv';
            $filePath = 'reports/' . $fileName;

            $this->generateCsv($filePath, $notifications);

            $report->markAsCompleted($filePath, $fileName);

            Log::channel('notifications')->info('Report generated', [
                'report_id' => $report->id,
                'file' => $filePath,
                'rows' => $notifications->count(),
            ]);
        } catch (\Throwable $e) {
            $report->markAsFailed($e->getMessage());

            Log::channel('notifications')->error('Report generation failed', [
                'report_id' => $report->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function failed(\Throwable $exception): void
    {
        $report = Report::find($this->reportId);

        if ($report && $report->status->isActive()) {
            $report->markAsFailed($exception->getMessage());
        }
    }

    private function applyFilters($query, ?array $filters): void
    {
        if (! $filters) {
            return;
        }

        if (! empty($filters['status'])) {
            $query->where('status', NotificationStatus::from($filters['status']));
        }

        if (! empty($filters['channel'])) {
            $query->where('channel', NotificationChannel::from($filters['channel']));
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }
    }

    private function generateCsv(string $filePath, $notifications): void
    {
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['ID', 'User ID', 'Channel', 'Status', 'Text', 'External ID', 'Error', 'Delivered At', 'Created At']);

        foreach ($notifications as $notification) {
            fputcsv($handle, [
                $notification->id,
                $notification->user_id,
                $notification->channel->value,
                $notification->status->value,
                $notification->text,
                $notification->external_id,
                $notification->error_message,
                $notification->delivered_at?->toIso8601String(),
                $notification->created_at->toIso8601String(),
            ]);
        }

        rewind($handle);
        $contents = stream_get_contents($handle);
        fclose($handle);

        Storage::disk('local')->put($filePath, $contents);
    }
}
