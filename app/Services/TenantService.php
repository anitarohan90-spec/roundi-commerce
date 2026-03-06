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
        $slug = request()->route('tenant') ?? request()->route('shop');

        // 2. If no route param, check if it's a Livewire update and use the session
        if (!$slug) {
            $slug = session('active_tenant_slug');
        }

        // 3. Last resort: URL segment (only if not a livewire call)
        if (!$slug && request()->segment(1) !== 'livewire') {
            $slug = request()->segment(2);
        }

        // Clear session and cached tenant if we have a different slug
        $currentSlug = session('active_tenant_slug');
        if ($currentSlug && $currentSlug !== $slug) {
            session()->forget('active_tenant_slug');
            session()->forget('active_tenant_id');
            $this->tenant = null;
        }

        if (is_string($slug)) {
            $this->tenant = Shop::where('slug', $slug)->first();

            // Save it so Livewire can find it in the next request
            if ($this->tenant) {
                session(['active_tenant_slug' => $slug]);
                session(['active_tenant_id' => $this->tenant->id]);
            }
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
