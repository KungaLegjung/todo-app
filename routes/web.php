<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/tasks'));

Route::get('/tasks',            [TaskController::class, 'index']);
Route::post('/tasks',           [TaskController::class, 'store']);
Route::get('/tasks/monthly',    [TaskController::class, 'monthly']);
Route::put('/tasks/{task}',     [TaskController::class, 'update']);
Route::delete('/tasks/{task}',  [TaskController::class, 'destroy']);