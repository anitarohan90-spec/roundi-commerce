<?php

namespace App\Models\Traits;

use App\Models\Scope\TenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait BelongsToShop
{
    protected static function bootBelongsToShop(): void
    {
        // ✅ Apply tenant scope globally
        static::addGlobalScope(new TenantScope());

        // ✅ Automatically set shop_id when creating new model
        static::creating(function (Model $model) {
            // Skip during console (e.g., seeding) unless explicitly set
            if (app()->runningInConsole() && !isset($model->shop_id)) {
                return;
            }

            $user = Auth::user();

            // If no shop_id is set explicitly, set it from user or default tenant
            if (!$model->shop_id) {
                if ($user && $user->shop_id) {
                    $model->shop_id = $user->shop_id;
                } else {
                    $defaultTenantId = config('app.default_tenant_id');
                    if ($defaultTenantId) {
                        $model->shop_id = $defaultTenantId;
                    }
                }
            }
        });
    }

    /**
     * Query without tenant scope (e.g. admin or system tasks).
     */
    public static function allTenants()
    {
        return (new static())->newQueryWithoutScope(TenantScope::class);
    }
}
