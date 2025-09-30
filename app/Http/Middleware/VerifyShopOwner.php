<?php

namespace App\Http\Middleware;

use App\Models\Shop;
use App\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifyShopOwner
{
    public function __construct(
        protected TenantService $tenant,
    ) {}

    // app/Http/Middleware/VerifyShopOwner.php

    public function handle(Request $request, Closure $next): Response
    {
        // Be explicit: we expect a user authenticated on the 'shop' guard.
        $user = Auth::guard('shop')->user();

        if (!$user) {
            // This check is now more precise.
            return redirect()->route('filament.shop.auth.login');
        }

        // Admins are allowed
        if ($user->role === 'super_admin' || $user->role === 'admin') {
            return $next($request);
        }

        // Shop-owner flow
        if ($user->role === 'shop_owner') {
            $shop = $this->tenant->getTenant();
            // $shop = $this->tenant->getTenant();

            if (!$shop || $shop->owner_id !== $user->id) {
                // Consider logging out of the specific guard instead of globally.
                Auth::guard('shop')->logout(); // More targeted than Auth::logout()
                return redirect()
                    ->route('filament.shop.auth.login')
                    ->withErrors(['data.email' => 'ACCESS DENIED. This is not your shop.']);
            }

            return $next($request);
        }

        // All other roles denied
        abort(403, 'Unauthorized.');
    }
}
