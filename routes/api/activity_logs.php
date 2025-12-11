<?php

use App\Http\Controllers\Api\Activity\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('activity-logs')->group(function (): void {
    Route::get('/', [ActivityLogController::class, 'index']);
});
