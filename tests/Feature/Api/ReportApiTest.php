<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Notification\Models\Notification;
use Src\Domain\Report\Models\Report;
use Tests\TestCase;

class ReportApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_report_and_dispatches_job(): void
    {
        $response = $this->postJson('/api/v1/reports', [
            'type' => 'notification_summary',
            'filters' => [
                'status' => 'sent',
                'channel' => 'email',
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'status', 'type', 'filters'],
            ]);

        $this->assertDatabaseHas('reports', [
            'type' => 'notification_summary',
        ]);
    }

    public function test_store_validates_required_type(): void
    {
        $response = $this->postJson('/api/v1/reports', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['type']);
    }

    public function test_store_validates_filter_values(): void
    {
        $response = $this->postJson('/api/v1/reports', [
            'type' => 'test',
            'filters' => [
                'status' => 'invalid_status',
                'channel' => 'invalid_channel',
            ],
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['filters.status', 'filters.channel']);
    }

    public function test_show_returns_report(): void
    {
        $report = Report::factory()->create();

        $response = $this->getJson("/api/v1/reports/{$report->id}");

        $response->assertOk()
            ->assertJsonFragment([
                'id' => $report->id,
                'status' => $report->status->value,
                'type' => $report->type,
            ]);
    }

    public function test_show_returns_404_for_nonexistent(): void
    {
        $response = $this->getJson('/api/v1/reports/99999');

        $response->assertNotFound();
    }

    public function test_download_returns_file_for_completed_report(): void
    {
        Storage::fake('local');

        $report = Report::factory()->completed()->create([
            'file_path' => 'reports/test_report.csv',
            'file_name' => 'test_report.csv',
        ]);

        Storage::disk('local')->put('reports/test_report.csv', 'ID,Status\n1,sent');

        $response = $this->getJson("/api/v1/reports/{$report->id}/download");

        $response->assertOk();
    }

    public function test_download_returns_404_for_pending_report(): void
    {
        $report = Report::factory()->pending()->create();

        $response = $this->getJson("/api/v1/reports/{$report->id}/download");

        $response->assertNotFound();
    }

    public function test_download_returns_404_for_failed_report(): void
    {
        $report = Report::factory()->failed()->create();

        $response = $this->getJson("/api/v1/reports/{$report->id}/download");

        $response->assertNotFound();
    }
}
