<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ShopRedirectController
{
    /**
     * Handle the incoming request.
     * Redirect a logged-in shop owner to their shop's admin panel.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // This route is protected by middleware, so we can assume the user is a shop_owner.
        $shop = $user->shop;

        if (! $shop) {
            // If for some reason the owner has no shop, redirect home with an error.
            return redirect('/')->with('error', 'Shop not found.');
        }

        // ✅ Production: redirect by domain or subdomain
        if (! app()->environment('local')) {
            if ($shop->domain) {
                // Prepend protocol for a full URL redirect.
                return redirect()->to("https://{$shop->domain}/admin");
            }
            if ($shop->subdomain) {
                return redirect()->to("https://{$shop->subdomain}/admin");
            }
        }
        
        // ✅ Localhost: always redirect to the slug-based path using a named route.
        // This is more robust than hardcoding 127.0.0.1:8000.
        return redirect()->route('shop.admin', ['slug' => $shop->slug]);
    }
}