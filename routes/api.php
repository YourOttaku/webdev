<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExternalApiController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

#маршрути
Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);

#короткі коментарі
Route::apiResource('tasks.comments', CommentController::class)->shallow();

# зовнішній зв'язок api
Route::prefix('external')->group(function () {
    Route::get('tasks', [ExternalApiController::class, 'index']);
    Route::get('tasks/{id}', [ExternalApiController::class, 'show'])->whereNumber('id');
    Route::post('tasks', [ExternalApiController::class, 'store']);
    Route::post('export/{task}', [ExternalApiController::class, 'export']);
});