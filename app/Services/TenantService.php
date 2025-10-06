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
        $this->currentShop = $this->detectBySlug($request);

        if (!$this->currentShop && Auth::guard('shop')->check()) {
            abort(403, 'No accessible shop found for this request.');
        }

        if ($this->currentShop) {
            app()->instance('tenant', $this->currentShop);
        }
    }

    private function detectBySlug(Request $request): ?Shop
    {
        // Filament passes the tenant parameter from route
        $tenantParam = $request->route('tenant');

        if ($tenantParam instanceof Shop) {
            return $tenantParam;
        }

        if (is_string($tenantParam)) {
            return Shop::where('slug', $tenantParam)->first();
        }

        // Fallback for public route /shop/{slug}
        $slug = $request->route('shop') ?? $request->segment(2);
        if ($slug) {
            return Shop::where('slug', $slug)->first();
        }

        return null;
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
