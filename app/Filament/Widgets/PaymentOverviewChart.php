<?php

namespace App\Filament\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Order;
use Filament\Widgets\ChartWidget;

class PaymentOverviewChart extends ChartWidget
{
    use HasShopAccess;
    protected static ?string $heading = 'Payments by Method';

    protected int|string|array $columnSpan = 'half';

    protected function getData(): array
    {
        $data = Order::query()
            ->selectRaw('payment_method, SUM(total) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Sales (KES)',
                    'data' => array_values($data),
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; // options: line, bar, doughnut, pie
    }
}
