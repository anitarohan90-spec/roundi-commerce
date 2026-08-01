<?php

namespace App\Filament\Shop\Resources\ShopResource\Pages;

use App\Filament\Shop\Resources\ShopResource;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditShop extends EditRecord
{
    protected static string $resource = ShopResource::class;


    public function mount(int|string|null $record = null): void
    {
        $this->record = $this->resolveRecord($record);
        $this->fillForm();
    }
    /**
     * Add a header action for quick public view.
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('view_public')
                ->label('View Public Page')
                ->icon('heroicon-o-building-storefront')
                ->url(fn() => Filament::getTenant()->publicUrl()) // Assumes you have a publicUrl() method on your Shop model
                ->openUrlInNewTab(),
        ];
    }
    // 💡 CRITICAL FIX: Tell the page how to resolve the record when the ID is missing from the URL.
    // We ignore the $key parameter and use the Resource's query (which is filtered by the tenant).
    protected function resolveRecord(mixed $key): Model
    {
        // This executes ShopResource::getEloquentQuery() and gets the single shop record.
        return $this->getResource()::getEloquentQuery()->firstOrFail();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit');
    }
}

