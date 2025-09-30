<?php
// app/Models/Scopes/TenantScope.php

namespace App\Models\Scope;

use App\Services\TenantService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        /** @var TenantService $tenant */
        $tenant = app(TenantService::class);

        $user = Auth::user();

        // 🚫 Skip scoping for admins
        if ($user && in_array($user->role, ['super_admin', 'admin'])) {
            return;
        }

        // ✅ Apply tenant filter for everyone else
        if ($tenantId = $tenant->getTenantId()) {
            $builder->where($model->getTable() . '.shop_id', $tenantId);
        }
    }
}


