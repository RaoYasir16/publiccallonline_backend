<?php

use Illuminate\Support\Facades\Route;

// Authentication APIs
Route::prefix('auth')->group(function (): void {
    Route::post('register', [App\Http\Controllers\API\Auth\AuthController::class, 'register']);
    Route::post('login', [App\Http\Controllers\API\Auth\AuthController::class, 'login']);
    Route::post('logout', [App\Http\Controllers\API\Auth\AuthController::class, 'logout'])->middleware('auth:sanctum');
});
Route::middleware('auth:sanctum')->group(function (): void {
    // Users Routs
    Route::get('/user', [App\Http\Controllers\API\UserController::class, 'user']);
});
