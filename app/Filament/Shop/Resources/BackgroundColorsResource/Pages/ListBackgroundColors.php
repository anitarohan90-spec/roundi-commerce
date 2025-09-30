<?php

namespace   App\Filament\Shop\Resources\BackgroundColorsResource\Pages;

use App\Filament\Shop\Resources\BackgroundColorsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBackgroundColors extends ListRecords
{
    protected static string $resource = \App\Filament\Shop\Resources\BackgroundColorsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}





