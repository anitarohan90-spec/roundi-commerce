<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Filament\Facades\Filament;

class ShopRedirectController
{
    /**
     * Handle redirect to correct shop panel or public storefront.
     */

    public function __invoke(Request $request, string $slug): View|RedirectResponse
    {
        // Look up the shop by slug
        $shop = Shop::where('slug', $slug)->first();

        if (! $shop) {
            abort(404, 'Shop not found');
        }

        // ✅ If user is logged in under this shop → redirect to dashboard
        if (auth('shop')->check()) {
            // This URL is incorrect because it doesn't match your panel's path
            // return redirect()->to("/shop/{$shop->slug}/dashboard");

            // ✅ This should be corrected to use your panel's path ("shop-admin")
            return redirect()->to("/shop-admin/{$shop->slug}/dashboard");
        }

        // ✅ Otherwise, show the public shop page
        return view('shop.show', compact('shop'));
    }
}

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Http\RedirectResponse;

// class ShopRedirectController
// {
//     /**
//      * Handle the incoming request.
//      * Redirect a logged-in shop owner to their shop's admin panel.
//      */
//     public function __invoke(Request $request): RedirectResponse
//     {
//         /** @var \App\Models\User $user */
//         $user = Auth::user();

//         // This route is protected by middleware, so we can assume the user is a shop_owner.
//         $shop = $user->shop;

//         if (! $shop) {
//             // If for some reason the owner has no shop, redirect home with an error.
//             return redirect('/')->with('error', 'Shop not found.');
//         }

//         // ✅ Production: redirect by domain or subdomain
//         if (! app()->environment('local')) {
//             if ($shop->domain) {
//                 // Prepend protocol for a full URL redirect.
//                 return redirect()->to("https://{$shop->domain}/admin");
//             }
//             if ($shop->subdomain) {
//                 return redirect()->to("https://{$shop->subdomain}/admin");
//             }
//         }

//         // ✅ Localhost: always redirect to the slug-based path using a named route.
//         // This is more robust than hardcoding 127.0.0.1:8000.
//         return redirect()->route('shop.admin', ['slug' => $shop->slug]);
//     }
// }
