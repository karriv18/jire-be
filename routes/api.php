<?php

use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [EmployeeController::class, 'login']);
    Route::post('/signup', [EmployeeController::class, 'store']);
    Route::post('/refresh', [EmployeeController::class, 'refresh']);
});

Route::middleware('auth:sanctum')->prefix('employee')->group(function () {
    Route::get('/index', [EmployeeController::class, 'index']);
});

Route::middleware('auth:sanctum')->prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::post('/create', [TaskController::class, 'store']);
    Route::get('/getTaskAllByEmployeeId/{id}', [TaskController::class, 'getTaskAllByEmployeeId']);
    Route::post('/updateStatus', [TaskController::class, 'statusChange']);
});
