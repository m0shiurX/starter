<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureTwoFactorVerified;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // 2FA Challenge routes - these should not have the EnsureTwoFactorVerified middleware
    Route::get('/two-factor/challenge', [AuthenticatedSessionController::class, 'showTwoFactorChallenge'])
        ->name('two-factor.challenge');
    Route::post('/two-factor/verify', [AuthenticatedSessionController::class, 'verifyTwoFactorChallenge'])
        ->name('two-factor.verify');

    // These routes should have the EnsureTwoFactorVerified middleware
    Route::middleware([EnsureTwoFactorVerified::class])->group(function () {
        // 2FA Setup routes (require 2FA verification first if enabled)
        Route::get('/two-factor/setup', [AuthenticatedSessionController::class, 'prepareTwoFactor'])
            ->name('two-factor.create');
        Route::post('/two-factor/confirm', [AuthenticatedSessionController::class, 'confirmTwoFactor'])
            ->name('two-factor.confirm');
        Route::get('/two-factor/recovery-codes', [AuthenticatedSessionController::class, 'showRecoveryCodes'])
            ->name('two-factor.recovery-codes');
        Route::delete('/two-factor/disable', [AuthenticatedSessionController::class, 'disableTwoFactor'])
            ->name('two-factor.disable');
    });

    // Logout   
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
    Route::get('confirm-password', [AuthenticatedSessionController::class, 'showConfirmPassword'])
        ->name('password.confirm');
    Route::post('confirm-password', [AuthenticatedSessionController::class, 'confirmPassword']);
});
