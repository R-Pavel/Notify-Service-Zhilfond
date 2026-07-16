<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\Http\Controllers\NotificationController;

Route::prefix('v1')->group(function () {
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::get('/notifications/{id}', [NotificationController::class, 'show']);
    Route::get('/users/{user_id}/notifications', [NotificationController::class, 'userHistory']);
});
