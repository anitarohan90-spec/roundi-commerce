<?php

namespace App\Services;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TenantService
{
    protected ?Shop $currentShop = null;

    public function detectFromRequest(Request $request): void
    {
        $this->currentShop = app()->isLocal()
            ? $this->detectForLocal($request)
            : $this->detectForProduction($request);

        if (! $this->currentShop && Auth::guard('shop')->check()) {
            abort(403, 'No accessible shop found for this request.');
        }

        // If a shop was found, make it globally accessible.
        if ($this->currentShop) {
            app()->instance('tenant', $this->currentShop);
        }
    }
    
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

