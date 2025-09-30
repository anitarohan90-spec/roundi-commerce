<?php
// app/Models/Traits/BelongsToShop.php

namespace App\Models\Traits;

use App\Models\Scope\TenantScope;
use App\Services\TenantService;
use Illuminate\Database\Eloquent\Model;

trait BelongsToShop
{
    protected static function bootBelongsToShop(): void
    {
        // Apply the global scope
        static::addGlobalScope(new TenantScope());

        // Auto-set shop_id when creating
        static::creating(function (Model $model) {
            $tenant = app(TenantService::class);

            if (!$model->shop_id && $tenantId = $tenant->getTenantId()) {
                $model->setAttribute('shop_id', $tenantId);
            }
        });
    }

    /**
     * Query without tenant scope.
     */
    public static function allTenants()
    {
        return (new static())->newQueryWithoutScope(TenantScope::class);
    }
}

