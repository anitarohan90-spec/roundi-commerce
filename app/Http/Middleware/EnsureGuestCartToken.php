<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Str;

class EnsureGuestCartToken
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        if (! session()->has('guest_cart_token')) {
            session()->put('guest_cart_token', (string) Str::uuid());
        }

        return $next($request);
    }
}
