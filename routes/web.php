<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\VerifieUser;

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes (Login & Register Pages)
Route::middleware('guest')->group(function () {
    Route::get('signin', function () {
        return view('auth.signin');
    })->name('signin.page');

    Route::get('signup', function () {
        return view('auth.register');
    })->name('signup');
});

// Authentication Routes
Route::post('signU', [AuthController::class, 'register'])
    ->name('signU');

Route::post('signin', [AuthController::class, 'login'])
    ->name('signin');

Route::post('logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Protected Routes (Requires Login)
Route::middleware('auth')->group(function () {
    // OTP Verification
    Route::get('OTP', function () {
        return view('auth.otp');
    })->name('OTP');

    Route::post('verify-otp', [AuthController::class, 'verifyOtp'])
        ->name('otp.verify');

    Route::post('resend-otp', [AuthController::class, 'resendOtp'])
        ->name('otp.resend');
});

// Protected Routes (Requires Login + Verification)
Route::middleware([VerifieUser::class])->group(function () {
    Route::get('profile', function () {
        return view('user.profile');
    })->name('profile');
});