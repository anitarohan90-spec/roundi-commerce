<?php

// namespace App\Filament\Shop\Pages\Auth;

// use Filament\Pages\Auth\Login as BaseLogin;

// class Login extends BaseLogin
// {
//     // By leaving this class empty, it will inherit the default `authenticate` method
//     // from BaseLogin. This method correctly performs authentication and then
//     // returns a LoginResponse, which we will customize in the next step.
//     // You no longer need to override the authenticate() method here.

// }






namespace App\Filament\Shop\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Auth;

class Login extends BaseLogin
{
    // protected static string $view = 'filament.shop.pages.auth.login';
    /**
     * Redirect to the current tenant's dashboard after login.
     */
    protected function getRedirectUrl(): string
    {

        $panel = Filament::getCurrentPanel();
        $shop = Filament::getTenant();

        if ($shop && $panel) {
            // ✅ Use generateUrl() to include tenant automatically
            return $panel->generateUrl('dashboard', tenant: $shop);
        }

        // Fallback if no tenant context is found
        return $panel?->generateUrl('dashboard') ?? '/';
    }
}









