<?php


namespace App\Filament\Admin\Resources\ShopResource\Pages;

use App\Filament\Admin\Resources\ShopResource;
use App\Models\Shop;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewShop extends ViewRecord
{
    protected static string $resource = ShopResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\SelectAction::make('switch_shop')
                ->label('Switch Shop')
                ->options(Shop::pluck('name', 'id'))
                ->after(function ($state) {
                    // ✅ Persist selection for HasShopAccess
                    session(['admin_active_shop_id' => $state]);
                })
                ->url(fn (string $state): string => static::getResource()::getUrl('view', [
                    'record' => $state,
                ])),

            Actions\EditAction::make(),
        ];
    }
}

