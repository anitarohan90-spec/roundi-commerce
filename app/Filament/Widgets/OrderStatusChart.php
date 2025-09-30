<?php

namespace App\Filament\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
     use HasShopAccess;
     
    protected static ?string $heading = 'Orders by Status';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = Order::query()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'labels' => array_keys($data),
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        '#F59E0B',
                        '#10B981',
                        '#EF4444',
                        '#6B7280',
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Bar chart is great for comparing statuses.
    }
}
