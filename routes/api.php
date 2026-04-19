<?php

use App\Http\Controllers\Api\AiGenerationLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WebsiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public auth routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });

    // Websites CRUD + AI generation
    Route::apiResource('websites', WebsiteController::class);

    // AI generation history
    Route::get('ai-logs',                          [AiGenerationLogController::class, 'index']);
    Route::get('websites/{website}/ai-logs',       [AiGenerationLogController::class, 'forWebsite']);
});
