<?php

declare(strict_types=1);

namespace Src\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Src\Domain\Report\Enums\ReportStatus;
use Src\Domain\Report\Models\Report;
use Src\Infrastructure\Report\Queue\GenerateNotificationReportJob;
use Src\Presentation\Http\Requests\GenerateReportRequest;
use Src\Presentation\Http\Resources\ReportResource;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function store(GenerateReportRequest $request): JsonResponse
    {
        $report = Report::create([
            'status' => ReportStatus::Pending,
            'type' => $request->validated('type'),
            'filters' => $request->validated('filters'),
        ]);

        dispatch(new GenerateNotificationReportJob($report->id));

        return (new ReportResource($report))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Report $report): ReportResource
    {
        return new ReportResource($report);
    }

    public function download(Report $report): BinaryFileResponse
    {
        if ($report->status !== ReportStatus::Completed) {
            abort(404, 'Report is not ready yet.');
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($report->file_path)) {
            abort(404, 'Report file not found.');
        }

        return response()->download(
            $disk->path($report->file_path),
            $report->file_name,
            ['Content-Type' => 'text/csv']
        );
    }
}
