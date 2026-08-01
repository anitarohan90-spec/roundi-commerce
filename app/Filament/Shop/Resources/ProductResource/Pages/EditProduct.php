<?php
namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\FeaturedProductsUpdated;
use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        ProductUpdated::dispatch($this->getRecord());
        FeaturedProductsUpdated::dispatch();
    }

}
