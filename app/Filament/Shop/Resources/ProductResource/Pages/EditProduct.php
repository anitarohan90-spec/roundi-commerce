<?php
namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated; // Import the event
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

    // This method is called after the form is saved


protected function afterSave(): void
{
    ProductUpdated::dispatch($this->record); // Pass full model
}

}
