<?php

namespace App\Filament;

use App\Filament\Traits\HasShopAccess;
use Filament\Resources\RelationManagers\RelationManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseRelationManager extends RelationManager
{
    use HasShopAccess;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return static::attachShopId($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return static::attachShopId($data);
    }
    /**
     * Restrict data shown inside all relation managers.
     */
    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();

        if (! $user) {
            return parent::getEloquentQuery()->whereRaw('1 = 0'); // deny if not logged in
        }

        // Admins & Super Admins → unrestricted
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return parent::getEloquentQuery();
        }

        // Shop Owners → only restrict if the related model has `shop_id`
        if ($user->role === 'shop_owner' && $user->shop) {
            $query = parent::getEloquentQuery();

            if (
                in_array('shop_id', $query->getModel()->getFillable()) ||
                Schema::hasColumn($query->getModel()->getTable(), 'shop_id')
            ) {
                return $query->where('shop_id', $user->shop->id);
            }

            // Otherwise, fallback: deny
            return $query->whereRaw('1 = 0');
        }

        // Everyone else → blocked
        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }
}
