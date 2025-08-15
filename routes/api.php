<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TodoController;

Route::middleware('api')->prefix('v1')->group(function () {
    // Root info for v1
    Route::get('/', function () {
        return response()->json(['data' => ['message' => 'API v1']]);
    });
    // Auth
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->middleware('throttle:20,1');
        Route::get('me', [AuthController::class, 'me']);

        // Todos
        Route::apiResource('todos', TodoController::class);
        Route::post('todos/{todo}/complete', [TodoController::class, 'complete']);
        Route::post('todos/{todo}/reopen', [TodoController::class, 'reopen']);
        Route::post('todos/bulk', [TodoController::class, 'bulk']);
    });
});
