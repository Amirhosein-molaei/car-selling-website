<?php

use App\Http\Controllers\Auth\AdminSetupController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Route;

// Normal users log in with an OTP code. Admins log in with a password after OTP verification.
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showPhone'])->name('login');
    Route::post('login', [LoginController::class, 'submitPhone'])->name('login.phone');

    Route::get('login/verify', [OtpController::class, 'show'])->name('login.verify');
    Route::post('login/verify', [OtpController::class, 'verify'])->name('login.verify.submit');
    Route::post('login/resend', [OtpController::class, 'resend'])->name('login.resend');
    Route::post('login/change-phone', [OtpController::class, 'changePhone'])->name('login.change-phone');

    Route::get('login/password', [LoginController::class, 'showPassword'])->name('login.password');
    Route::post('login/password', [LoginController::class, 'storePassword'])->name('login.password.submit');

    // First login of an admin or super admin: name, national code and a strong password.
    Route::get('admin/setup', [AdminSetupController::class, 'show'])->name('admin.setup');
    Route::post('admin/setup', [AdminSetupController::class, 'store'])->name('admin.setup.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
