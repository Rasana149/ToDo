<?php

use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::patch('/tasks/{task}', [TaskController::class, 'update']);
Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

Route::get('/trash', [TaskController::class, 'trash'])->name('tasks.trash');

Route::get('/task/restore/{id}', [TaskController::class, 'restore'])->name('tasks.restore');
Route::get('/task/force-delete/{id}', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');


    