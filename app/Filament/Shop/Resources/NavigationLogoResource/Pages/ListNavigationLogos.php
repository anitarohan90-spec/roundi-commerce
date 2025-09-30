<?php

namespace App\Filament\Shop\Resources\NavigationLogoResource\Pages;

use App\Filament\Shop\Resources\NavigationLogoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNavigationLogos extends ListRecords
{
    protected static string $resource = NavigationLogoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
