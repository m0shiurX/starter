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

        $user = $request->user();

        // If user has 2FA enabled, redirect to challenge
        if ($user && $user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.challenge');
        }

        // If user doesn't have 2FA set up, redirect to setup
        if ($user && !$user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.create')
                ->with('message', 'Please set up two-factor authentication for your account.');
        }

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
    public function prepareTwoFactor(Request $request): Response | RedirectResponse
    {
        $user = $request->user();

        // Generate new secret if user doesn't have 2FA enabled
        if (!$user->hasTwoFactorEnabled()) {
            // Generate 2FA secret and QR code
            $secret = $user->createTwoFactorAuth();

            return Inertia::render('auth/two-factor-setup', [
                'qrCode' => $secret->toQr(),
                'uri' => $secret->toUri(),
                'string' => $secret->toString(),
            ]);
        }

        return redirect()->route('two-factor.challenge');
    }


    /**
     * Confirm and activate two-factor authentication.
     */
    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();

        if ($user->validateTwoFactorCode($validated['code'])) {
            $user->enableTwoFactor();
            $user->generateRecoveryCodes();

            $request->session()->put('two_factor_verified', true);

            return redirect()->route('two-factor.recovery-codes')
                ->with('status', 'Two-factor authentication has been enabled.');
        }

        return back()->withErrors([
            'code' => 'The provided two-factor authentication code was invalid.',
        ]);
    }

    /**
     * Show the two-factor challenge page.
     */
    public function showTwoFactorChallenge(): Response
    {
        return Inertia::render('auth/two-factor-challenge');
    }



    /**
     * Handle the two-factor authentication challenge.
     */
    public function verifyTwoFactorChallenge(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validate the 2FA code here
        // This implementation will need to be adapted to your 2FA library
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        if ($user && $user->validateTwoFactorCode($validated['code'])) {
            $request->session()->put('two_factor_verified', true);
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return back()->withErrors([
            'code' => 'The provided two-factor authentication code was invalid.',
        ]);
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

    /**
     * Disable two-factor authentication.
     */
    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->disableTwoFactor();

        return redirect()->route('profile.edit')
            ->with('status', 'Two-factor authentication has been disabled.');
    }
}
