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

        if (!$shop && auth()->check()) {
            $user = auth()->user();

            if ($user instanceof \App\Models\User) {
                $shop = $user->getDefaultTenant($panel) ?? $user->ownedShop ?? $user->shops()->first();
            }
        }

        if ($shop && $panel) {
            return $panel->getUrl($shop);
        }

        if ($panel) {
            return $panel->getUrl();
        }

        return '/';
    }
}










