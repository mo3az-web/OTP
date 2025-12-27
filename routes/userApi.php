<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Group all user-related routes here

// this is for password reset via OTP
Route::prefix('userApi')->group(function () {

    // Forgot password: enter email
    Route::get('forgot-password', [UserController::class, 'forgotPasswordForm'])
         ->name('forgot.password');

    Route::post('forgot-password', [UserController::class, 'sendOtp'])
         ->name('forgot.password.send');

    // OTP verification
    Route::get('forgot-otp', [UserController::class, 'showOtpForm'])
         ->name('forgot.password.otp');

    Route::post('forgot-otp', [UserController::class, 'verifyOtp'])
         ->name('forgot.password.otp.verify');

    // Reset password
    Route::get('reset-password', [UserController::class, 'showResetForm'])
         ->name('reset.password');

    Route::post('reset-password', [UserController::class, 'resetPassword'])
         ->name('reset.password.update');
});

// user profile routes (protected by auth middleware)
Route::middleware('auth')->prefix('userApi')->group(function () {
    Route::get('profile', [UserController::class, 'profile'])
         ->name('profile');

    Route::get('profile/edit', [UserController::class, 'editProfile'])
         ->name('profile.edit');

    Route::post('profile/update', [UserController::class, 'updateProfile'])
         ->name('profile.update');
});

