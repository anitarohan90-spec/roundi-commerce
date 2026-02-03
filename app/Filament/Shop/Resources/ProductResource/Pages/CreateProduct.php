<?php

namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    /**
     * Dispatch the cart.updated event after a product is created.
     */
    protected function afterSave(): void
    {
        ProductUpdated::dispatch($this->record); // Pass full model
    }
}
