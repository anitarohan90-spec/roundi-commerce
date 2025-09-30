<?php

namespace App\Filament\Widgets;

use App\Filament\Traits\HasShopAccess;
use App\Models\Order;
use App\Enums\OrderStatus;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\Carbon;

class OrderStats extends BaseWidget
{
    use HasShopAccess;
    protected static ?string $pollingInterval = '30s';
    protected int | string | array $columnSpan = 'full';

    protected function getCards(): array
    {
        // 🚀 Use a single, optimized query to get all counts
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $stats = Order::query()
            ->selectRaw("
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as delivered_count,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today_count,
                SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as this_week_count,
                SUM(CASE WHEN status IN (?, ?, ?) THEN 1 ELSE 0 END) as pending_count
            ", [
                OrderStatus::DELIVERED, // Delivered
                $today, // Today's orders
                $startOfWeek, $endOfWeek, // This week's orders
                OrderStatus::PAID, OrderStatus::ASSIGNED, OrderStatus::ENROUTE // Pending
            ])
            ->first();

        return [
            Card::make('Delivered Orders', $stats->delivered_count)
                ->description('All-time delivered')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color(OrderStatus::DELIVERED->getColor()),

            Card::make("Today's Orders", $stats->today_count)
                ->description('Orders placed today')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('primary'),

            Card::make('This Week', $stats->this_week_count)
                ->description('Orders placed this week')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('info'),

            Card::make('Pending Orders', $stats->pending_count)
                ->description('Orders awaiting delivery')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),
        ];
    }
}
