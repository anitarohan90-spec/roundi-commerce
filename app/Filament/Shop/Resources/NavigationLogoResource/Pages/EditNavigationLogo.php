<?php

namespace App\Filament\Shop\Resources\NavigationLogoResource\Pages;

use App\Filament\Shop\Resources\NavigationLogoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNavigationLogo extends EditRecord
{
    protected static string $resource = NavigationLogoResource::class;

    protected function afterSave(): void
    {
        // Media is handled automatically by Spatie Media Library
        // No manual manipulation needed
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
