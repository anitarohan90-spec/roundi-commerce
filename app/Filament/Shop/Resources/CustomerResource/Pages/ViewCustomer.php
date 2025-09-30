<?php

namespace App\Filament\Shop\Resources\CustomerResource\Pages;

use App\Filament\Shop\Resources\CustomerResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Actions;

class ViewCustomer extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('view_on_map')
                ->label('View on Map')
                ->icon('heroicon-o-map')
                ->color('info')
                ->url(fn($record) =>
                    $record->latitude && $record->longitude
                        ? "https://www.google.com/maps/search/?api=1&query={$record->latitude},{$record->longitude}"
                        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($record->address)
                )
                ->openUrlInNewTab(),
        ];
    }
}
