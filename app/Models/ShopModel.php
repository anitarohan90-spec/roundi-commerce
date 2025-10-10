<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class ShopModel extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Tenant Auto Scope
    |--------------------------------------------------------------------------
    */
    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $query) {
            if ($tenant = Filament::getTenant()) {
                $query->where('shop_id', $tenant->id);
            }
        });

        static::creating(function ($model) {
            if ($tenant = Filament::getTenant()) {
                $model->shop_id = $tenant->id;
            }
        });
    }
}
