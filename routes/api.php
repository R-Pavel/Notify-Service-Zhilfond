<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\Http\Controllers\NotificationController;

Route::prefix('v1')->group(function () {
    Route::prefix('notifications')->group(function () {
        Route::post('/', [NotificationController::class, 'store']);
        Route::post('/bulk', [NotificationController::class, 'storeBulk']);
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/{id}', [NotificationController::class, 'show']);
        Route::post('/{id}/retry', [NotificationController::class, 'retry']);
        Route::post('/retry-all', [NotificationController::class, 'retryAll']);
    });
});
