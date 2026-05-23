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
        $data = $this->data;
        $record = $this->record;
        if (isset($data['logo']) && $data['logo']) {
            if (!$record->hasMedia('logos') || $record->getFirstMedia('logos')->file_name !== basename($data['logo'])) {
                $record->clearMediaCollection('logos');
                $record->addMedia(storage_path('app/public/logos/' . basename($data['logo'])))
                    ->preservingOriginal()
                    ->toMediaCollection('logos');
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
