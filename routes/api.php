<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\Http\Controllers\NotificationController;
use Src\Presentation\Http\Controllers\ReportController;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::get('/notifications/{notification}', [NotificationController::class, 'show']);
    Route::get('/users/{userId}/notifications', [NotificationController::class, 'userHistory']);

    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/reports/{report}', [ReportController::class, 'show']);
    Route::get('/reports/{report}/download', [ReportController::class, 'download']);
});
