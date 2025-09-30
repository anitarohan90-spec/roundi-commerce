<?php

namespace App\Filament\Shop\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStats extends ChartWidget
{
    use HasShopAccess;

    protected static ?string $heading = 'Orders by Status';
    protected static ?string $maxHeight = '300px';

    // Responsive layout
    protected int|string|array $columnSpan = [
        'default' => 12, // full width on mobile
        'md' => 4,       // half width on medium+
    ];

    protected function getData(): array
    {
        $data = HasShopAccess::filterQuery(Order::query())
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
                        '#F59E0B', // pending
                        '#10B981', // completed
                        '#EF4444', // cancelled
                        '#6B7280', // others
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
