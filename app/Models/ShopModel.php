<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class ShopModel extends Model
{
    protected static function booted(): void
    {
        // ✅ Skip scoping when running in console (migrate, seed, tinker, etc.)
        if (!app()->runningInConsole()) {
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
}
