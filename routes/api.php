<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\Http\Controllers\NotificationController;
use Src\Presentation\Http\Controllers\ReportController;

Route::prefix('v1')->group(function () {
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::get('/users/{user_id}/notifications', [NotificationController::class, 'userHistory']);

    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/reports/{id}', [ReportController::class, 'show']);
    Route::get('/reports/{id}/download', [ReportController::class, 'download']);
});
