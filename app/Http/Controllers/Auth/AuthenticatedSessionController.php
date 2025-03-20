<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login page.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse|Response
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Check if user has 2FA enabled
        $user = $request->user();
        if ($user->hasTwoFactorEnabled()) {
            // Only redirect to the challenge, don't render it directly
            return redirect()->route('two-factor.challenge');
        }

        // Note: We'll handle the suggestion to enable 2FA after successful login
        // in the dashboard or elsewhere, not during the login flow
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show the two-factor authentication setup page.
     */
    public function prepareTwoFactor(Request $request): Response
    {
        $secret = $request->user()->createTwoFactorAuth();

        return Inertia::render('auth/two-factor-setup', [
            'qrCode' => $secret->toQr(),
            'uri' => $secret->toUri(),
            'string' => $secret->toString(),
        ]);
    }

    /**
     * Confirm and activate two-factor authentication.
     */
    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|numeric|digits:6'
        ]);

        $activated = $request->user()->confirmTwoFactorAuth($request->code);

        if (!$activated) {
            return back()->withErrors(['code' => 'Invalid two-factor authentication code']);
        }

        // Generate recovery codes
        $recoveryCodes = $request->user()->generateRecoveryCodes(8);

        return redirect()->route('two-factor.recovery-codes', [
            'codes' => $recoveryCodes,
        ]);
    }

    /**
     * Show the two-factor challenge page.
     */
    public function showTwoFactorChallenge(): Response
    {
        // If user is already verified in this session, redirect to dashboard
        if (session('two_factor_verified')) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return Inertia::render('auth/two-factor-challenge');
    }

    /**
     * Handle the two-factor authentication challenge.
     */
    public function verifyTwoFactorChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();

        // Check if it's a recovery code
        if (strlen($request->code) > 8) {
            if (!$user->useRecoveryCode($request->code)) {
                return back()->withErrors(['code' => 'Invalid recovery code']);
            }
        } else {
            // Verify 2FA code
            if (!$user->validateTwoFactorCode($request->code)) {
                return back()->withErrors(['code' => 'Invalid two-factor authentication code']);
            }
        }

        // Mark as verified for this session
        session(['two_factor_verified' => true]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Show the recovery codes page.
     */
    public function showRecoveryCodes(Request $request): Response
    {
        return Inertia::render('auth/two-factor-recovery-codes', [
            'codes' => $request->codes ?? $request->user()->getRecoveryCodes(),
        ]);
    }

    /**
     * Show the confirm password page.
     */
    public function showConfirmPassword(): Response
    {
        return Inertia::render('auth/confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function confirmPassword(Request $request): RedirectResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
