<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    /**
     * The routes that should be excluded from verification.
     *
     * @var array
     */
    protected $except = [
        'two-factor.challenge',
        'two-factor.verify',
        'logout'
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

        if ($user && $user->hasTwoFactorEnabled() && !session('two_factor_verified')) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }

    /**
     * Determine if the request has a URI that should be excluded from verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function inExceptArray($request)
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
