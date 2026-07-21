<?php

declare(strict_types=1);

namespace Tests\Feature\Jobs;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Report\Enums\ReportStatus;
use Src\Domain\Report\Models\Report;
use Src\Infrastructure\Report\Queue\GenerateNotificationReportJob;
use Tests\TestCase;

class GenerateReportJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_generates_csv_report(): void
    {
        Storage::fake('local');

        $report = Report::factory()->pending()->create();
        $user = User::factory()->create();
        Notification::factory()->count(3)->for($user)->create();

        $job = new GenerateNotificationReportJob($report->id);
        $job->handle();

        $freshReport = $report->fresh();

        $this->assertEquals(ReportStatus::Completed, $freshReport->status);
        $this->assertNotNull($freshReport->file_path);
        $this->assertNotNull($freshReport->file_name);
        $this->assertNotNull($freshReport->generated_at);

        Storage::disk('local')->assertExists($freshReport->file_path);
    }

    public function test_job_applies_filters(): void
    {
        Storage::fake('local');

        $report = Report::factory()->pending()->create([
            'filters' => ['status' => 'sent'],
        ]);

        $user = User::factory()->create();
        Notification::factory()->sent()->count(2)->for($user)->create();
        Notification::factory()->pending()->count(1)->for($user)->create();

        $job = new GenerateNotificationReportJob($report->id);
        $job->handle();

        $content = Storage::disk('local')->get($report->fresh()->file_path);
        $lines = explode("\n", trim($content));

        // Header + 2 sent notifications
        $this->assertCount(3, $lines);
    }

    public function test_job_marks_failed_on_exception(): void
    {
        $report = Report::factory()->pending()->create([
            'filters' => ['status' => 'invalid_status'],
        ]);

        $job = new GenerateNotificationReportJob($report->id);
        $job->handle();

        $this->assertEquals(ReportStatus::Failed, $report->fresh()->status);
        $this->assertNotNull($report->fresh()->error_message);
    }

    public function test_job_has_correct_retry_config(): void
    {
        $job = new GenerateNotificationReportJob(1);

        $this->assertEquals(3, $job->tries);
        $this->assertEquals(120, $job->timeout);
    }
}
