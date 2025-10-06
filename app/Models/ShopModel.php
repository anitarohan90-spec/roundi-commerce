<?php
// app/Models/ShopModel.php

namespace App\Models;

// use App\Models\Scope\TenantScope;
use App\Services\TenantService;
use Illuminate\Database\Eloquent\Model;

abstract class ShopModel extends Model
{
    protected static function booted(): void
    {
        // static::addGlobalScope(new TenantScope());

        static::creating(function (Model $model) {
            $tenant = app(TenantService::class);

            if (!$model->shop_id && $tenantId = $tenant->getTenantId()) {
                $model->setAttribute('shop_id', $tenantId);
            }
        });
    }
}
