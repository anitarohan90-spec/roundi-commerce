<?php

namespace App\Filament\Shop\Resources\BackgroundColorsResource\Pages;

use App\Filament\Shop\Resources\BackgroundColorsResource;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBackgroundColor extends EditRecord
{
    protected static string $resource = BackgroundColorsResource::class;

   protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}




