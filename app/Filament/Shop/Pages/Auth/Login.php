<?php
namespace App\Filament\Shop\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    protected function getRedirectUrl(): string
    {
        $panel = Filament::getCurrentPanel();
        $shop = Filament::getTenant();

        if ($shop && $panel) {
            return $panel->generateUrl('dashboard', tenant: $shop);
        }

        return $panel?->generateUrl('dashboard') ?? '/';
    }
}










