<?php

namespace App\Filament\Shop\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use Carbon\Carbon;
use Filament\Widgets\LineChartWidget;

class OrdersTrendChart extends LineChartWidget
{
    use HasShopAccess;

    protected static ?string $heading = 'Orders & Revenue This Week';
    protected int|string|array $columnSpan = 'full';

    protected function getFilters(): ?array
    {
        return [
            'orders'  => 'Orders Count',
            'revenue' => 'Revenue (KES)',
            'sales'   => 'Units Sold',
            'carted'  => 'Units Added to Cart',
        ];
    }

    protected function getData(): array
    {
        $filter = $this->filter ?? 'orders';
        $startDate = Carbon::now()->startOfWeek();
        $endDate = Carbon::now()->endOfWeek();

        $days = collect(range(0, 6))->map(fn ($i) => $startDate->copy()->addDays($i)->format('D'));
        $dateRange = collect(range(0, 6))->map(fn ($i) => $startDate->copy()->addDays($i)->toDateString());

        $values = [];
        $data = $this->fetchDataByFilter($filter, $startDate, $endDate);

        foreach ($dateRange as $date) {
            $values[] = $data[$date] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => match ($filter) {
                        'orders'  => 'Orders',
                        'revenue' => 'Revenue (KES)',
                        'sales'   => 'Units Sold',
                        'carted'  => 'Units Added to Cart',
                        default   => 'Data',
                    },
                    'data' => $values,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.2)',
                ],
            ],
            'labels' => $days->toArray(),
        ];
    }

    protected function fetchDataByFilter(string $filter, Carbon $startDate, Carbon $endDate): array
    {
        switch ($filter) {
            case 'orders':
                $query = HasShopAccess::filterQuery(Order::query())
                    ->selectRaw('DATE(created_at) as date, COUNT(*) as value')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date');
                break;
            case 'revenue':
                $query = HasShopAccess::filterQuery(Order::query())
                    ->selectRaw('DATE(created_at) as date, SUM(total) as value')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date');
                break;
            case 'sales':
                $query = HasShopAccess::filterQuery(OrderItem::query())
                    ->selectRaw('DATE(created_at) as date, SUM(qty) as value')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date');
                break;
            case 'carted':
                $query = HasShopAccess::filterQuery(CartItem::query())
                    ->selectRaw('DATE(created_at) as date, SUM(qty) as value')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('date');
                break;
            default:
                return [];
        }

        return $query->pluck('value', 'date')->all();
    }
}
