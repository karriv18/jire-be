<?php

use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TeamsController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [EmployeeController::class, 'login'])->name('login');
    Route::post('/signup', [EmployeeController::class, 'store']);
    Route::post('/refresh', [EmployeeController::class, 'refresh']);
});

Route::prefix('dashboard')->group(function () {
    Route::get('/index', [DashboardController::class, 'index']);
});

Route::prefix('employee')->group(function () {
    Route::get('/index', [EmployeeController::class, 'index']);
    Route::get('/getUserById/{id}', [EmployeeController::class, 'getUserById']);
});

Route::prefix('sprint')->group(function () {
    Route::get('/', [SprintController::class, 'index']);
    Route::post('/addSprint', [SprintController::class, 'store']);
    Route::get('/getSprintById/{id}', [SprintController::class, 'getSprintById']);
    Route::put('/updateSprint/{id}', [SprintController::class, 'updateSprint']);
    Route::post('/deactivateSprint', [SprintController::class, 'deactivateSprint']);
});

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::post('/create', [TaskController::class, 'store']);
    Route::get('/getTaskAllByEmployeeId/{id}', [TaskController::class, 'getTaskAllByEmployeeId']);
    Route::post('/updateStatus', [TaskController::class, 'statusChange']);
    Route::post('/getTasksBySprint/', [TaskController::class, 'getTaskBySprintId']);
    Route::put('/updateTask/{id}', [TaskController::class, 'updateTask']);
});

Route::prefix('project')->group(function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::post('/addProject', [ProjectController::class, 'store']);
    Route::get('/getProject/{id}', [ProjectController::class, 'getProjectById']);
    Route::put('/status/', [ProjectController::class, 'statusChange']);
    Route::put('/updateProject/{id}', [ProjectController::class, 'updateProject']);
});


Route::prefix('team')->group(function () {
    Route::get('/', [TeamsController::class, 'index']);
    Route::post('/create', [TeamsController::class, 'store']);

});

Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/getNotification/{id}', [NotificationController::class, 'getNotification'])->name('getNotification');
    Route::put('/markAsRead', [NotificationController::class, 'markAsRead']);
});

Route::prefix('authentication')->group(function () { 
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
    Route::post('/register', [AuthenticationController::class, 'register'])->name('register');
    Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');

    Route::middleware('auth:sanctum')->group(function () { 
        Route::post('/refresh-token', [AuthenticationController::class, 'refresh'])->name('refresh');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [EmployeeController::class, 'user'])->name('user');
});