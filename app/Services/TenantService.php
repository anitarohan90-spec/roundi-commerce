<?php

namespace App\Services;

use App\Models\Shop;
use Illuminate\Http\Request;

class TenantService
{
    protected ?Shop $tenant = null;

    public function resolveTenant(): ?Shop
    {
        if ($this->tenant) return $this->tenant;

        $slug = request()->route('tenant') ?? request()->segment(2);

        if (is_string($slug)) {
            $this->tenant = Shop::where('slug', $slug)->first();
        }

        if (!$this->tenant) {
            abort(404, 'Shop not found.');
        }

        return $this->tenant;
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
