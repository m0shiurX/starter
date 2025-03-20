<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureTwoFactorVerified
{
    /**
     * The routes that should be excluded from verification.
     *
     * @var array
     */
    private $except = [
        'two-factor.challenge',
        'two-factor.verify',
        'two-factor.create',
        'two-factor.confirm',
        'logout',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Skip verification for certain routes
        if ($this->inExceptArray($request)) {
            return $next($request);
        }

        // If 2FA is enabled but not verified for this session, redirect to challenge
        if ($user && $user->hasTwoFactorEnabled() && ! session('two_factor_verified')) {
            return redirect()->route('two-factor.challenge');
        }

        // If 2FA is not set up yet, redirect to setup page
        if ($user && ! $user->hasTwoFactorEnabled() && ! $request->routeIs('two-factor.create')) {
            return redirect()->route('two-factor.create')
                ->with('message', 'You need to set up two-factor authentication to continue.');
        }

        return $next($request);
    }

    /**
     * Determine if the request has a URI that should be excluded from verification.
     *
     * @param  Request  $request
     * @return bool
     */
    private function inExceptArray($request)
    {
        foreach ($this->except as $except) {
            if ($except !== '/') {
                $except = trim($except, '/');
            }

            if ($request->routeIs($except)) {
                return true;
            }
        }

        return false;
    }
}
