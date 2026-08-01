<?php

namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Events\FeaturedProductsUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterSave(): void
    {
        ProductUpdated::dispatch($this->getRecord());
        FeaturedProductsUpdated::dispatch();
    }
}
