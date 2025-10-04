<?php

// namespace App\Services;

// use App\Models\Shop;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

// class TenantService
// {
//     protected ?Shop $currentShop = null;

//     /**
//      * Detects and sets the current tenant with a clear priority:
//      * 1. From the URL (domain/subdomain in production, slug in local).
//      * 2. From the session if a tenant_id is stored.
//      * 3. From the authenticated user's relationship as a last resort.
//      */
//     public function detectFromRequest(Request $request): void
//     {
//         $shop = app()->isLocal()
//             ? $this->detectForLocal($request)
//             : $this->detectForProduction($request);

//         if (!$shop) {
//             $shop = $this->detectFromSession();
//         }

//         // Final fallback for a logged-in user who might have lost their session tenant_id
//         if (!$shop && Auth::guard('shop')->check()) {
//             $shop = Auth::guard('shop')->user()->shop;
//         }

//         $this->currentShop = $shop;

//         // This check now only fails if all detection methods are unsuccessful.
//         if (!$this->currentShop && Auth::guard('shop')->check()) {
//             abort(403, 'No accessible shop found for this request.');
//         }

//         // If a shop was found, make it globally accessible.
//         if ($this->currentShop) {
//             app()->instance('tenant', $this->currentShop);
//         }
//     }

//     /**
//      * Detect tenant in production (domain/subdomain).
//      */
//     private function detectForProduction(Request $request): ?Shop
//     {
//         $host = $request->getHost();
//         return Shop::where('domain', $host)
//             ->orWhere('subdomain', $host)
//             ->first();
//     }

//     /**
//      * Detect tenant in a local environment from the URL slug.
//      * This is more reliable when paired with Filament's tenant routing.
//      */
//     private function detectForLocal(Request $request): ?Shop
//     {
//         // Filament's multi-tenancy puts the tenant object or slug in the 'tenant' route parameter.
//         $slug = $request->route('tenant');

//         // Fallback for non-Filament tenant routes that use a segment.
//         if (!$slug) {
//             // Assumes URL like /shop/{slug}/...
//             $slug = $request->segment(2);
//         }

//         if (is_object($slug) && $slug instanceof Shop) {
//             return $slug;
//         }

//         return $slug ? Shop::where('slug', $slug)->first() : null;
//     }

//     /**
//      * Detect tenant from the session.
//      */
//     private function detectFromSession(): ?Shop
//     {
//         $tenantId = session('tenant_id');
//         return $tenantId ? Shop::find($tenantId) : null;
//     }

//     public function getTenant(): ?Shop
//     {
//         return $this->currentShop;
//     }

//     public function getTenantId(): ?int
//     {
//         return $this->currentShop?->id;
//     }

//     public function setTenant(Shop $shop): void
//     {
//         $this->currentShop = $shop;
//         app()->instance('tenant', $shop);
//     }
// }

namespace App\Services;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantService
{
    protected ?Shop $currentShop = null;

    public function detectFromRequest(Request $request): void
{
    $this->currentShop = $this->detectForLocal($request); // unified logic

    if (! $this->currentShop && Auth::guard('shop')->check()) {
        abort(403, 'No accessible shop found for this request.');
    }

    if ($this->currentShop) {
        app()->instance('tenant', $this->currentShop);
    }
}


    // public function detectFromRequest(Request $request): void
    // {
    //     $this->currentShop = app()->isLocal()
    //         ? $this->detectForLocal($request)
    //         : $this->detectForProduction($request);

    //     if (! $this->currentShop && Auth::guard('shop')->check()) {
    //         abort(403, 'No accessible shop found for this request.');
    //     }

    //     // If a shop was found, make it globally accessible.
    //     if ($this->currentShop) {
    //         app()->instance('tenant', $this->currentShop);
    //     }
    // }

    /**
     * Detect tenant in a local environment (slug first, then auth fallback).
     */
    private function detectForLocal(Request $request): ?Shop
    {
        $slug = $request->segment(2); // Assumes URL like /shop/{slug}/...
        if ($slug) {
            $shop = Shop::where('slug', $slug)->first();
            if ($shop) return $shop;
        }

        // Fallback for logged-in users when not visiting a direct shop URL
        if (Auth::guard('shop')->check()) {
            return Shop::where('owner_id', Auth::guard('shop')->id())->first();
        }

        return null;
    }

    /**
     * Detect tenant in production (domain/subdomain).
     */
    private function detectForProduction(Request $request): ?Shop
    {
        $host = $request->getHost();
        return Shop::where('domain', $host)
            ->orWhere('subdomain', $host)
            ->first();
    }

    public function getTenant(): ?Shop
    {
        return $this->currentShop;
    }


    public function getTenantId(): ?int
    {
        return $this->currentShop?->id;
    }

    public function setTenant(Shop $shop): void
    {
        $this->currentShop = $shop;
        app()->instance('tenant', $shop);
    }
}

