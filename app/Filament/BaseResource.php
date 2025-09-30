<?php

namespace App\Filament;

use App\Filament\Traits\HasShopAccess;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Resource;

abstract class BaseResource extends Resource
{

     /**
     * Standardized shop_id field logic for Filament forms.
     * - Admins & Super Admins → choose shop.
     * - Shop Owners → hidden, auto-set by BelongsToShop.
     */
    protected static function shopField(): array
    {
        return [
            Select::make('shop_id')
                ->relationship('shop', 'name')
                ->visible(fn () => in_array(Auth::user()?->role, ['admin', 'super_admin']))
                ->required(fn () => in_array(Auth::user()?->role, ['admin', 'super_admin'])),

            Hidden::make('shop_id')
                ->default(fn () => Auth::user()?->role === 'shop_owner' ? Auth::user()->shop->id : null)
                ->dehydrated(true)
                ->visible(fn () => Auth::user()?->role === 'shop_owner'),
        ];
    }
   
}
