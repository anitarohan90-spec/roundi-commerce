<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Services\TenantService;

abstract class ShopModel extends Model
{
    protected static function booted(): void
    {
        // ✅ Skip scoping when running in console (migrate, seed, tinker, etc.)
        if (!app()->runningInConsole()) {
            static::addGlobalScope('tenant', function (Builder $query) {
                // Try Filament tenant first (for admin panels)
                $tenant = Filament::getTenant();
                
                // If no Filament tenant, try TenantService (for public storefront)
                if (!$tenant && app()->bound(TenantService::class)) {
                    $tenant = app(TenantService::class)->getTenant();
                }
                
                if ($tenant) {
                    $query->where($query->qualifyColumn('shop_id'), $tenant->id);
                }
            });

            static::creating(function ($model) {
                // Try Filament tenant first (for admin panels)
                $tenant = Filament::getTenant();
                
                // If no Filament tenant, try TenantService (for public storefront)
                if (!$tenant && app()->bound(TenantService::class)) {
                    $tenant = app(TenantService::class)->getTenant();
                }
                
                if ($tenant) {
                    $model->shop_id = $tenant->id;
                }
            });
        }
    }
}
