<?php

namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterSave(): void
    {
        // Media is handled automatically by Spatie Media Library
        // Removed event dispatch to prevent continuous refresh
    }
}
