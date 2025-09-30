<?php

namespace App\Filament\Shop\Resources\SiteFooterResource\Pages;

use App\Filament\Shop\Resources\SiteFooterResource;

use Filament\Resources\Pages\ManageRecords;

class ManageSiteFooter extends ManageRecords
{
    protected static string $resource = SiteFooterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create button
        ];
    }
}
