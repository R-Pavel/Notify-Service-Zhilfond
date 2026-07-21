<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Domain\Report\Enums\ReportStatus;
use Src\Domain\Report\Models\Report;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'status' => ReportStatus::Pending,
            'type' => 'notification_summary',
            'filters' => null,
            'file_path' => null,
            'file_name' => null,
            'error_message' => null,
            'generated_at' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => ReportStatus::Pending]);
    }

    public function processing(): static
    {
        return $this->state(fn () => ['status' => ReportStatus::Processing]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => ReportStatus::Completed,
            'file_path' => 'reports/report_1.csv',
            'file_name' => 'report_1.csv',
            'generated_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'status' => ReportStatus::Failed,
            'error_message' => fake()->sentence(),
        ]);
    }
}
