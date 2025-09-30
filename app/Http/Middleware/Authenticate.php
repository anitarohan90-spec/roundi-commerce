<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Check if the request is for any of the registered Filament panels.
        // This makes the middleware aware of all your panels (e.g., 'admin', 'shop').
        foreach (Filament::getPanels() as $panel) {
            // We only care about the 'shop' panel for this special redirect logic.
            if ($panel->getId() !== 'shop') {
                continue;
            }

            // Check if the current request URL path belongs to the shop panel.
            // e.g., if the panel path is 'shop', this will match 'domain.com/shop/*'
            if ($request->is($panel->getPath() . '/*') || $request->is($panel->getPath())) {
                // If it is a shop panel route, redirect to the shop panel's specific login URL.
                return $panel->getLoginUrl();
            }
        }

        // For all other unauthenticated requests, use the default 'login' route.
        return route('login');
    }
}
