<?php
// app/Services/CartTokenService.php
namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class CartTokenService
{
    public static function getOrCreateGuestToken(): string
    {
        if (! Session::has('guest_cart_token')) {
            Session::put('guest_cart_token', Str::uuid()->toString());
        }

        return Session::get('guest_cart_token');
    }
}
