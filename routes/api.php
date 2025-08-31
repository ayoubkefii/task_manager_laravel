<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Auth routes (no middleware required)
require __DIR__.'/auth.php';

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Task routes (protected by auth)
Route::middleware(['auth:sanctum'])->group(function () {
    // Enhanced task endpoints - Specific routes first (before apiResource)
    Route::get('tasks/stats/overview', [TaskController::class, 'getStats'])->name('tasks.stats');
    Route::post('tasks/bulk-update-status', [TaskController::class, 'bulkUpdateStatus'])->name('tasks.bulk-update-status');
    Route::get('tasks/overdue', [TaskController::class, 'getOverdueTasks'])->name('tasks.overdue');
    Route::get('tasks/due-today', [TaskController::class, 'getTasksDueToday'])->name('tasks.due-today');
    Route::get('tasks/status/{status}', [TaskController::class, 'getTasksByStatus'])->name('tasks.by-status');
    
    // Standard task routes
    Route::apiResource('tasks', TaskController::class);
    Route::patch('tasks/{task}/reassign', [TaskController::class, 'reassign'])->name('tasks.reassign');
    Route::get('users', [TaskController::class, 'getUsers'])->name('users.index');
});
