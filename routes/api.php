<?php

use Illuminate\Support\Facades\Route;

// Config API
Route::get('config', [App\Http\Controllers\API\ConfigController::class, 'index']);

// Authentication APIs
Route::prefix('auth')->group(function (): void {
    Route::post('register', [App\Http\Controllers\API\Auth\AuthController::class, 'register']);
    Route::post('login', [App\Http\Controllers\API\Auth\AuthController::class, 'login']);
    Route::post('social-login', [App\Http\Controllers\API\Auth\AuthController::class, 'socialLogin']);
    Route::post('logout', [App\Http\Controllers\API\Auth\AuthController::class, 'logout'])->middleware('auth:sanctum');
});
Route::middleware('auth:sanctum')->group(function (): void {
    // Users Routs
    Route::get('/user', [App\Http\Controllers\API\UserController::class, 'show']);
    Route::post('/update-profile', [App\Http\Controllers\API\UserController::class, 'update']);

    // Freelancer
    Route::prefix('freelancers')->group(function (): void {
        // Freelancer Request
        Route::post('/register', [App\Http\Controllers\API\FreelancerRequestController::class, 'index']);
        // Freelancer Categories
        Route::get('/categories', [App\Http\Controllers\API\FreelancerCategoryController::class, 'index']);

    });

});
