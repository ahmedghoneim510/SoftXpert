<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });
});
Route::middleware(['auth:sanctum'])->prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::get('/{task}', [TaskController::class, 'show'])->middleware('task.owner');
    Route::post('/', [TaskController::class, 'store'])->middleware('role:manager');
    Route::put('/{task}', [TaskController::class, 'update'])->middleware('role:manager');
    Route::patch('/{task}/status', [TaskController::class, 'updateStatus'])->middleware('task.owner');
    Route::post('/{task}/dependencies', [TaskController::class, 'addDependency'])->middleware('role:manager');
    Route::delete('/{task}/dependencies/{dependency}', [TaskController::class, 'removeDependency'])->middleware('role:manager');
});
