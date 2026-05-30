<?php
namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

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
        // Media is handled automatically by Spatie Media Library
        // Removed event dispatch to prevent continuous refresh
    }

}
