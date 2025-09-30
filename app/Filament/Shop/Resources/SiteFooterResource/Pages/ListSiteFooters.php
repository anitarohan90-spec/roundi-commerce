<?php

namespace App\Filament\Shop\Resources\SiteFooterResource\Pages;

use App\Filament\Shop\Resources\SiteFooterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSiteFooters extends ListRecords
{
    protected static string $resource = SiteFooterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
