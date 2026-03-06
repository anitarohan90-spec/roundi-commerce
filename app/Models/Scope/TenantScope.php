<?php

namespace App\Models\Scope;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // ✅ Skip scoping for Shop model (it's tenant itself)
        if ($model instanceof \App\Models\Shop) {
            return;
        }

        // ✅ 1. Skip scoping during artisan commands (migrations, seeding)
        if (app()->runningInConsole()) {
            return;
        }

        $user = Auth::user();

        // ✅ 2. Skip scoping for admins (can view all tenants)
        if ($user && in_array($user->role, ['super_admin', 'admin'])) {
            return;
        }

        // ✅ 3. Use logged-in user shop_id if available
        if ($user && $user->shop_id) {
            $builder->where($model->getTable() . '.shop_id', $user->shop_id);
            return;
        }

        // ✅ 4. Fallback to default tenant if no user is logged in
        $defaultTenantId = config('app.default_tenant_id');
        if ($defaultTenantId) {
            $builder->where($model->getTable() . '.shop_id', $defaultTenantId);
        }
    }
}
