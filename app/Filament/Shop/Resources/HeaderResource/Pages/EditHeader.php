<?php

// app/Filament/Resources/HeaderResource/Pages/EditHeader.php
namespace App\Filament\Shop\Resources\HeaderResource\Pages;

use App\Filament\Shop\Resources\HeaderResource;
use Filament\Resources\Pages\EditRecord;

class EditHeader extends EditRecord
{
    protected static string $resource = HeaderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }
}

