<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

# RESTful-маршрути
Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);

# коментарі: список і створення вкладені в задачу, решта - неглибокі
Route::apiResource('tasks.comments', CommentController::class)->shallow();