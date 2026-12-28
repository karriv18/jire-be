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

Route::middleware('auth:sanctum')->get('/test-auth', function (Request $request) {
    return response()->json([
        'authenticated' => true,
        'user' => $request->user(),
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
    Route::post('/signup', [EmployeeController::class, 'store']);
    Route::post('/refresh', [AuthenticationController::class, 'refresh']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthenticationController::class, 'logout']);
    });
});

Route::prefix('dashboard')->group(function () {
    Route::get('/index', [DashboardController::class, 'index']);
});

Route::prefix('employee')->group(function () {
    Route::get('/', [EmployeeController::class, 'index']);
    Route::get('/getUserById/{id}', [EmployeeController::class, 'getUserById']);
    // Route::get();
});

Route::prefix('sprints')->group(function () {
    Route::get('/', [SprintController::class, 'index']);
    Route::post('/add-sprint', [SprintController::class, 'store']);
    Route::get('/get-sprint-by-id/{id}', [SprintController::class, 'getSprintById']);
    Route::put('/update/{id}', [SprintController::class, 'updateSprint']);
    Route::post('/deactivate', [SprintController::class, 'deactivateSprint']);
});

Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::post('/create', [TaskController::class, 'store']);
    Route::get('/get-task-all-by-employee-id/{id}', [TaskController::class, 'getTaskAllByEmployeeId']);
    Route::post('/update-status', [TaskController::class, 'statusChange']);
    Route::get('/get-tasks-by-sprint/{id}', [TaskController::class, 'getTaskBySprintId']);
    Route::get('/get-tasks-listings/{id}', [TaskController::class, 'getTasksBySprintIdListing']);
    Route::put('/update-task/{id}', [TaskController::class, 'update']);
});

Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::post('/add-project', [ProjectController::class, 'store']);
    Route::get('/get-project/{id}', [ProjectController::class, 'getById']);
    Route::put('/status/', [ProjectController::class, 'statusChange']);
    Route::put('/update/{id}', [ProjectController::class, 'update']);
});


Route::prefix('team')->group(function () {
    Route::get('/', [TeamsController::class, 'index']);
    Route::get('/users/{id}', [TeamsController::class, 'getUserByTeam']);
    Route::post('/create', [TeamsController::class, 'store']);
    Route::get('/get-team/{id}', [TeamsController::class, 'getById']);
    Route::put('/update/{id', [TeamsController::class, 'update']);
});

Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/getNotification/{id}', [NotificationController::class, 'getNotification'])->name('getNotification');
    Route::put('/markAsRead', [NotificationController::class, 'markAsRead']);
});

// Route::prefix('authentication')->group(function () { 
//     Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
//     Route::post('/register', [AuthenticationController::class, 'register'])->name('register');
//     Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');

//     Route::middleware('auth:sanctum')->group(function () { 
//         Route::post('/refresh-token', [AuthenticationController::class, 'refresh'])->name('refresh');
//     });
// });

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [EmployeeController::class, 'user'])->name('user');
});