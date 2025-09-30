<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use App\Models\User;

class AuthRedirect
{
    

    public static function for(User $user): string
    {
        return match ($user->role) {
            User::ROLE_SUPER_ADMIN => route('filament.admin.pages.dashboard'),
            User::ROLE_ADMIN       => route('filament.admin.pages.dashboard'),
            User::ROLE_SHOP_OWNER => filament()->getPanel('shop')->getUrl(), // 👈 cleaner
            User::ROLE_CUSTOMER    => '/',
            User::ROLE_DRIVER      => '/',
            default                => route('dashboard'),
        };
    }
}
