<?php

namespace App\Filament\Shop\Resources\MarqueeMessageResource\Pages;

use App\Filament\Shop\Resources\MarqueeMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListMarqueeMessages extends ListRecords
{
    protected static string $resource = MarqueeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return []; // disable create
    }
}
