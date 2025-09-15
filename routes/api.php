<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Task Routes
Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);          // GET /api/tasks
    Route::post('/', [TaskController::class, 'store']);         // POST /api/tasks
    Route::get('/stats', [TaskController::class, 'stats']);     // GET /api/tasks/stats
    Route::get('/{task}', [TaskController::class, 'show']);     // GET /api/tasks/{id}
    Route::put('/{task}', [TaskController::class, 'update']);   // PUT /api/tasks/{id}
    Route::delete('/{task}', [TaskController::class, 'destroy']); // DELETE /api/tasks/{id}
});

// User Routes
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);          // GET /api/users
    Route::post('/', [UserController::class, 'store']);         // POST /api/users
    Route::get('/{user}', [UserController::class, 'show']);     // GET /api/users/{id}
    Route::get('/{user}/tasks', [UserController::class, 'tasks']); // GET /api/users/{id}/tasks
    Route::put('/{user}', [UserController::class, 'update']);   // PUT /api/users/{id}
    Route::delete('/{user}', [UserController::class, 'destroy']); // DELETE /api/users/{id}
});
