<?php

namespace App\Providers\Filament;

use App\Filament\Shop\Pages\Auth\Login;
use App\Models\Shop;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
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
use App\Filament\Shop\Resources\ShopResource;

class ShopPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('shop')
            ->path('manage')
            ->authGuard('shop')
            ->login(Login::class)
            // We tell Filament that a User has a 'shops' relationship
            ->tenant(Shop::class, 'slug', 'shops')
            // ✅ Use Filament's helper to get the tenant's name.
            ->brandName(fn() => Filament::getTenant()?->name ?? config('app.name'))
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->resources([
                ShopResource::class,
                \App\Filament\Shop\Resources\CollectionPointResource::class,
                \App\Filament\Shop\Resources\DriverResource::class,
                \App\Filament\Shop\Resources\AssignmentResource::class,
            ])
            ->discoverResources(in: app_path('Filament/Shop/Resources'), for: 'App\\Filament\\Shop\\Resources')
            ->discoverPages(in: app_path('Filament/Shop/Pages'), for: 'App\\Filament\\Shop\\Pages')
            ->pages([
                \App\Filament\Shop\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Shop/Widgets'), for: 'App\\Filament\\Shop\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ])
            // 👇 ADD THIS CODE BLOCK
            ->navigationItems([
                NavigationItem::make('View My Shop')
                    ->url(fn() => Filament::getTenant()?->publicUrl(), shouldOpenInNewTab: true)
                    ->icon('heroicon-o-building-storefront')
                    ->sort(2) // Show it *before* the "My Shop" (edit) link
                    ->visible(fn() => (bool) Filament::getTenant()),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
