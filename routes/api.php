<?php

use Illuminate\Http\Request;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::post("/register", function(){ 
//     return response()->json("Hi"); //{["Hi"]};
// });
Route::prefix('auth')->group(function () {
    Route::post('/login', [EmployeeController::class, 'login']);
});

Route::prefix('employee')->group(function () {
    Route::get("/index", [EmployeeController::class, 'index']);
    Route::post("/register", [EmployeeController::class, 'store']);
});

// {
//     "name": "karl",
//     "email": "karlkarl@gmail.com", 
//     "password": "passingpassing", 
//     "position": "Developer"
// }