<?php

namespace App\Providers\Filament;

use App\Filament\Shop\Pages\Auth\Login;
use App\Http\Middleware\IdentifyTenant;
use App\Http\Middleware\VerifyShopOwner;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ShopPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // 1. Build the dynamic brand name
        $baseName = config('app.name');
        $slug = request()->route('slug');

        // Use a ternary operator for a cleaner assignment
        $brandName = $slug ? "{$baseName} " . ucfirst($slug) : $baseName;

        // --- END CRITICAL FIX AREA ---

        return $panel
            ->id('shop')
            ->path('shop')
            ->authGuard('shop')
            ->login(Login::class)     // mystore.roundi.com/shop
            ->profile()
            ->brandName($brandName)
            ->colors(['primary' => Color::Emerald])

            ->discoverResources(
                in: app_path('Filament/Shop/Resources'),
                for: 'App\\Filament\\Shop\\Resources'
            )
            ->discoverPages(in: app_path('Filament/Shop/Pages'), for: 'App\\Filament\\Shop\\Pages')
            ->pages([
                \App\Filament\Shop\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Shop/Widgets'), for: 'App\\Filament\\Shop\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
                // uncomment more widgets as needed
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                IdentifyTenant::class, // tenant detection
            ])
            ->authMiddleware([
                Authenticate::class,
                VerifyShopOwner::class,
            ]);
    }
}

