<?php

namespace App\Services;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TenantService
{
    protected ?Shop $tenant = null;

    public function resolveTenant(): ?Shop
    {
        // 1. Try the route parameter (for page loads)
        $routeTenant = request()->route('tenant') ?? request()->route('shop');

        // 2. If the route provides a Shop model, use it directly.
        if ($routeTenant instanceof Shop) {
            $this->tenant = $routeTenant;
        }

        // 3. If the route parameter is a slug, resolve it normally.
        if (is_string($routeTenant)) {
            $this->tenant = Shop::where('slug', $routeTenant)->first();
        }

        // 4. If no tenant was resolved from the route, fallback to session.
        if (!$this->tenant) {
            $this->tenant = Shop::find(session('active_tenant_id'));
        }

        // 5. Last resort: URL segment (only if not a Livewire call)
        if (!$this->tenant && request()->segment(1) !== 'livewire') {
            $segment = request()->segment(2);
            if (is_string($segment)) {
                $this->tenant = Shop::where('slug', $segment)->first();
            }
        }

        $currentSlug = session('active_tenant_slug');
        if ($currentSlug && $this->tenant && $currentSlug !== $this->tenant->slug) {
            session()->forget('active_tenant_slug');
            session()->forget('active_tenant_id');
        }

        if ($this->tenant) {
            session(['active_tenant_slug' => $this->tenant->slug]);
            session(['active_tenant_id' => $this->tenant->id]);
        }

        if (!$this->tenant) {
            abort(404, 'Shop not found.');
        }

        return $this->tenant;
    }


    // In TenantService.php, add this method:
    public function setTenant(Shop $shop)
    {
        $this->tenant = $shop;
        session(['active_tenant_slug' => $shop->slug]);
        session(['active_tenant_id' => $shop->id]);
    }

    public function getTenant(): ?Shop
    {
        return $this->tenant ?? $this->resolveTenant();
    }

    public function getTenantSlug(): ?string
    {
        return $this->getTenant()?->slug;
    }

    public function getTenantId(): ?int
    {
        return $this->getTenant()?->id;
    }
}
