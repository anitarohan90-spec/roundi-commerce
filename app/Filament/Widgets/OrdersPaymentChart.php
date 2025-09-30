<?php

namespace App\Filament\Widgets;

// Make sure you have this 'use' statement
use Filament\Widgets\ChartWidget;

// Ensure your class 'extends ChartWidget'
class OrdersPaymentChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
        // Your chart logic here...
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line'; // or 'bar', 'pie', etc.
    }
}
