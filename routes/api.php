<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectInfraController;
use App\Http\Middleware\ApiKeyMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::middleware(ApiKeyMiddleware::class)->group(function () {

    Route::post('/infra/pengerjaan-infra', [ProjectInfraController::class, 'createOrUseProjectAndTask'])
        ->name('project.infra.create_or_use');
    Route::get('/infra/sync-kanban', [ProjectInfraController::class, 'syncNonNewProjectsToKanban'])->name('api.infra.sync_kanban');
});
