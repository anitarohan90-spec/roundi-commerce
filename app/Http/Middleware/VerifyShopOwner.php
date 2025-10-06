<?php

namespace App\Filament\Shop\Middleware;

use App\Models\Shop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifyShopOwner
{
    /**
     * Ensure the logged-in user owns or can manage the shop.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Resolve the tenant (shop)
        $shop = $request->route('tenant') instanceof Shop
            ? $request->route('tenant')
            : Shop::where('slug', $request->route('tenant'))->first();

        if (! $shop) {
            abort(404, 'Shop not found.');
        }

        $user = Auth::user();

        // ✅ Allow super admins or global admins
        if ($user && ($user->role === 'super_admin' || $user->role === 'admin')) {
            return $next($request);
        }

        // ✅ Allow the shop owner to access their own shop
        if ($user && $user->id === $shop->owner_id && $user->role === 'shop_owner') {
            return $next($request);
        }

        // ❌ Access denied — redirect to login or show message
        return redirect(
            filament()->getPanel('shop')?->getLoginUrl(['tenant' => $shop->slug])
            ?? url('/shop/login')
        )->withErrors([
            'data.email' => 'Access denied — you do not own or manage this shop.',
        ]);
    }
}
