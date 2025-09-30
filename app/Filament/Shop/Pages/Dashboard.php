<?php

namespace App\Filament\Shop\Pages;

use App\Filament\Shop\Widgets\{
    ExpiringShopsWidget,
    OrdersTrendChart,
    OrderStatusChart,
    OrderStats,
    PaymentOverviewChart,
    ShopStats
};
use Filament\Pages\Page;

// use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Shop Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static string $view = 'filament.shop.pages.dashboard';
    protected static string $routePath = '/';

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    protected function getFooterColumns(): int | array
    {
        return [
            'default' => 1, // mobile: single column
            'md' => 4,      // tablet & above: two columns
        ];
    }

    // Corrected method for Filament v3
    public function getFooterWidgets(): array
    {
        return [
            ShopStats::class,            
            OrdersTrendChart::class,            
            OrderStatusChart::class,
            ExpiringShopsWidget::class,
            // PaymentOverviewChart::class,
            // OrderStats::class,
            // PaymentOverviewChart::class,
        ];
    }
}
