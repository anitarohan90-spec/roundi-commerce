<?php

namespace App\Filament\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Product;
use Filament\Widgets\ChartWidget;

class TopSellingProducts extends ChartWidget
{

    use HasShopAccess;

    protected static ?string $heading = 'Top Selling Products';

    protected static ?string $maxHeight = '100px';

    protected function getData(): array
    {
        $products = Product::query()
            ->withCount('orderItems as sales_count')
            ->orderByRaw('(select count(*) from order_items where products.id = order_items.product_id) desc')
            ->take(5)
            ->get();


        return [
            'datasets' => [
                [
                    'label' => 'Units Sold',
                    'data' => $products->pluck('sales_count'),
                    'backgroundColor' => [
                        '#FF6384',
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                    ],
                ],
            ],
            'labels' => $products->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
