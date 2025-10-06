<?php

namespace App\Filament\Shop\Widgets;

use App\Models\Product;
use App\Models\Category;
use App\Models\Header;
use App\Filament\Traits\HasShopAccess;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class ShopStats extends BaseWidget
{
    /**
     * Only show widget if logged in.
     */
    public static function canView(): bool
    {
        return Auth::check();
    }

    protected function getCards(): array
    {
        $user = Auth::user();
        // Get the current tenant once to use in all URLs
        $tenant = Filament::getTenant();

        // If for some reason there is no tenant, exit early to avoid errors.
        if (!$tenant) {
            return [];
        }

        $query = fn(string $model) => HasShopAccess::filterQuery($model::query());

        return [
            Card::make('Welcome', $user?->name ?? 'Guest')
                ->description('Logged in as')
                ->color('primary')
                ->url(route(
                    'filament.shop.pages.dashboard',
                    // Pass the tenant to the route parameters
                    ['tenant' => $tenant]
                )),

            Card::make('Products', $query(Product::class)->count())
                ->description('Total Products')
                ->color('success')
                // ✅ Pass the tenant as a parameter to the safeRoute helper
                ->url($this->safeRoute('filament.shop.resources.products.index', ['tenant' => $tenant])),

            Card::make('Categories', $query(Category::class)->count())
                ->description('Total Categories')
                ->color('info')
                // ✅ Pass the tenant as a parameter to the safeRoute helper
                ->url($this->safeRoute('filament.shop.resources.categories.index', ['tenant' => $tenant])),

            Card::make('Header Settings', $query(Header::class)->count())
                ->description('Header Configurations')
                ->color('warning')
                // ✅ Pass the tenant as a parameter to the safeRoute helper
                ->url($this->safeRoute('filament.shop.resources.headers.index', ['tenant' => $tenant])),
        ];
    }

    /**
     * Safe route resolver to avoid crashes if route is missing.
     */
    protected function safeRoute(string $name, array $params = []): string
    {
        return app('router')->has($name) ? route($name, $params) : '#';
    }
}


// namespace App\Filament\Shop\Widgets;

// use App\Models\Product;
// use App\Models\Category;
// use App\Models\Header;
// use App\Filament\Traits\HasShopAccess;
// use Filament\Facades\Filament;
// use Illuminate\Support\Facades\Auth;
// use Filament\Widgets\StatsOverviewWidget as BaseWidget;
// use Filament\Widgets\StatsOverviewWidget\Card;

// class ShopStats extends BaseWidget
// {
//     /**
//      * Only show widget if logged in.
//      */
//     public static function canView(): bool
//     {
//         return Auth::check();
//     }

//     protected function getCards(): array
//     {
//         $user = Auth::user();

//         $query = fn(string $model) => HasShopAccess::filterQuery($model::query());

//         return [
//             Card::make('Welcome', $user?->name ?? 'Guest')
//                 ->description('Logged in as')
//                 ->color('primary')
//                 ->url(route(
//                     'filament.shop.pages.dashboard',
//                     // Pass the current tenant to the route helper
//                     ['tenant' => Filament::getTenant()]
//                 )),

//             Card::make('Products', $query(Product::class)->count())
//                 ->description('Total Products')
//                 ->color('success')
//                 ->url($this->safeRoute('filament.shop.resources.products.index')),

//             Card::make('Categories', $query(Category::class)->count())
//                 ->description('Total Categories')
//                 ->color('info')
//                 ->url($this->safeRoute('filament.shop.resources.categories.index')),

//             Card::make('Header Settings', $query(Header::class)->count())
//                 ->description('Header Configurations')
//                 ->color('warning')
//                 ->url($this->safeRoute('filament.shop.resources.headers.index')),
//         ];
//     }

//     /**
//      * Safe route resolver to avoid crashes if route is missing.
//      */
//     protected function safeRoute(string $name, array $params = []): string
//     {
//         return app('router')->has($name) ? route($name, $params) : '#';
//     }
// }
