<?php

declare(strict_types=1);

use App\Http\Controllers\Platform\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Middleware\EnsureTwoFactorVerified;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

// Routes that require both authentication and 2FA verification (if enabled)
Route::middleware(['auth', 'verified', EnsureTwoFactorVerified::class])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('admins', [AdminController::class, 'index'])->name('admin');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
