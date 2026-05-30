<?php

namespace App\Filament\Shop\Resources\NavigationLogoResource\Pages;

use App\Filament\Shop\Resources\NavigationLogoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNavigationLogo extends CreateRecord
{
    protected static string $resource = NavigationLogoResource::class;

    protected function afterSave(): void
    {
        // Media is handled automatically by Spatie Media Library
        // No manual manipulation needed
    }
}
