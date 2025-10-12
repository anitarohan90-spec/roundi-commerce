<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;
// ✅ Add the correct 'use' statement for Filament v3
use Filament\Http\Middleware\DisableTenantContext;

class Kernel extends HttpKernel
{
    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,

        ],
    ];


    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        // your existing middleware...

    ];
}
