<?php

namespace App\Filament\Shop\Resources\OrderResource\Pages;

use App\Filament\Shop\Resources\OrderResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\ChartWidget;
use App\Filament\Widgets\OrdersPaymentChart;
use App\Filament\Widgets\OrderStats;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\OrdersTrendChart;
use App\Filament\Widgets\PaymentOverviewChart;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            // OrderStatsOverview::class,
            // OrderTrendsChart::class,
        ];
    }
}

class OrderStatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            BaseWidget\Card::make('Total Orders', \App\Models\Order::count()),
            BaseWidget\Card::make('Pending Orders', \App\Models\Order::where('status', 'pending')->count()),
            BaseWidget\Card::make('Completed Orders', \App\Models\Order::where('status', 'completed')->count()),
        ];
    }
}

class OrderTrendsChart extends ChartWidget
{
    protected static ?string $heading = 'Orders Over Time';

    protected function getData(): array
    {
        $data = \App\Models\Order::selectRaw('DATE(order_date) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => array_values($data->toArray()),
                ],
            ],
            'labels' => array_keys($data->toArray()),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getFooterWidgets(): array
    {
        return [
            OrderStats::class,
            OrdersTrendChart::class,
            OrdersPaymentChart::class,
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PaymentOverviewChart::class,
            OrderStatusChart::class,
        ];
    }
}
