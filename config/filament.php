<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Filament Panels
    |--------------------------------------------------------------------------
    |
    | Register all Filament panels you want available in this app.
    |
    */

    'panels' => [
        App\Providers\Filament\AdminPanelProvider::class,
        App\Providers\Filament\ShopPanelProvider::class, // ✅ must be added here
    ],

];

