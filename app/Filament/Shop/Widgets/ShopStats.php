<?php

namespace App\Filament\Shop\Widgets;

use App\Filament\Traits\UsesTenantRoutes;
use App\Models\Product;
use App\Models\Category;
use App\Models\Header;
use App\Filament\Traits\HasShopAccess;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Facades\Auth;

class ShopStats extends BaseWidget
{
    use UsesTenantRoutes;

    public static function canView(): bool
    {
        return Auth::guard('shop')->check();
    }

    protected function getCards(): array
    {
        $tenant = Filament::getTenant();

        if (!$tenant) {
            return [];
        }

        $panelId = Filament::getCurrentPanel()?->getId() ?? 'shop';
        $slug = $tenant->slug;

        $query = fn (string $model) => HasShopAccess::filterQuery($model::query());

        return [
            Card::make('Welcome', Auth::guard('shop')->user()?->name ?? 'Guest')
                ->description('Logged in as')
                ->color('primary')
                ->url($this->tenantRoute("filament.{$panelId}.pages.dashboard")),

            Card::make('Products', $query(Product::class)->count())
                ->description('Total Products')
                ->color('success')
                ->url($this->tenantRoute("filament.{$panelId}.resources.products.index")),

            Card::make('Categories', $query(Category::class)->count())
                ->description('Total Categories')
                ->color('info')
                ->url($this->tenantRoute("filament.{$panelId}.resources.categories.index")),

            Card::make('Header Settings', $query(Header::class)->count())
                ->description('Header Configurations')
                ->color('warning')
                ->url($this->tenantRoute("filament.{$panelId}.resources.headers.index")),
        ];
    }
}