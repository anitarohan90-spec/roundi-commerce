<?php

namespace App\Filament\Shop\Resources\MarqueeMessageResource\Pages;

use App\Filament\Shop\Resources\MarqueeMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMarqueeMessage extends EditRecord
{
    protected static string $resource = MarqueeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
