<?php

namespace App\Observers;

use App\Models\Order;
use App\Events\DriverDataSynced;

class OrderObserver
{
    public function saved(Order $order): void
    {
        if ($order->driver_id && $order->driver?->driver) {
            // $order->driver is User, ->driver is Driver
            event(new DriverDataSynced($order->driver->driver));
        }
    }
}
