<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware('guest:admin')->group(function (): void {
    Route::get('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login']);
    Route::get('password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [App\Http\Controllers\Admin\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [App\Http\Controllers\Admin\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
    Route::get('password/confirm', [App\Http\Controllers\Admin\Auth\ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
    Route::post('password/confirm', [App\Http\Controllers\Admin\Auth\ConfirmPasswordController::class, 'confirm']);
    Route::get('email/verify', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'resend'])->name('verification.resend');
});
Route::middleware('auth:admin')->group(function (): void {
    // Logout
    Route::post('logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::resource('/customers', App\Http\Controllers\Admin\CustomerController::class);
    Route::resource('/freelancers', App\Http\Controllers\Admin\FreelancerController::class);

    // Freelancer Categories
    Route::resource('/freelancer-categories', App\Http\Controllers\Admin\FreelancerCategoryController::class);


    // User Activity
    Route::get('/activities', [App\Http\Controllers\Admin\UserActivityController::class, '__invoke'])->name('activities');

    Route::get("test", function (): void {
        $user = App\Models\User::query()->find(8);
        dump(
            Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture),
            Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_picture),
        );
        echo "<img src='" . Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_picture) . "' />";
        dd($user, $user->profile_picture, $user->profile_picture_url);
    });
});
