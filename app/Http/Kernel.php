<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware groups.
     */
    protected $middlewareGroups = [
        'web' => [
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            // Uncomment if you want CSRF protection for forms
            // \App\Http\Middleware\VerifyCsrfToken::class,
            // \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            \App\Http\Middleware\IdentifyTenant::class, // Add here
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\EnsureGuestCartToken::class,
            // \App\Http\Middleware\NoCache::class,
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \Illuminate\Session\Middleware\AuthenticateSession::class,
            // \App\Http\Middleware\IdentifyTenant::class, // Add here
        ],
    ];

    /**
     * The application's route middleware (aliases).
     */
    protected $routeMiddleware = [
        'role' => \App\Http\Middleware\RoleMiddleware::class,
        'nocache' => \App\Http\Middleware\NoCache::class,
        'tenant.identify'   => \App\Http\Middleware\IdentifyTenant::class,
        'tenant.verifyShop' => \App\Http\Middleware\VerifyShopOwner::class,
        'verify.shop.owner' => \App\Http\Middleware\VerifyShopOwner::class,
    ];
}
