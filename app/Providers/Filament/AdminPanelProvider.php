<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // 1. Return the fully configured panel in a single chain
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile()
            // 2. PASS A CLOSURE to brandName()
            ->brandName(function () {
                $baseName = config('app.name');
                $record = request()->route('record'); // Get the route parameter

                // Check if we are on a shop page and $record is a Shop model
                if ($record instanceof \App\Models\Shop) {
                    return "{$baseName} " . ucfirst($record->name);
                }

                // Check if it's a string (maybe a slug on a create page? less likely)
                if (is_string($record)) {
                    return "{$baseName} " . ucfirst($record);
                }

                // Fallback for Dashboard, List pages, etc.
                return $baseName;
            })
            ->authGuard('admin')
            ->colors(['primary' => Color::Amber])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    /**
     * NOTE: This static method is likely redundant because pages are already
     * registered in the panel configuration chain with ->pages([...]).
     * It is kept here to meet the "without removing anything" requirement.
     */
    public static function getPages(): array
    {
        return [
            Pages\Dashboard::class,
        ];
    }
}
