<?php

namespace App\Observers;

use App\Models\Order;
use App\Events\DriverDataSynced;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function created(Order $order): void
    {
        try {
            // Send WhatsApp notifications for new orders
            $checkoutService = app(CheckoutService::class);
            $checkoutService->notifyAdmin($order);
            $checkoutService->notifyCustomer($order);
            
            Log::info("WhatsApp notifications sent for new order #{$order->number}");
        } catch (\Throwable $e) {
            Log::error("Failed to send WhatsApp notifications for order #{$order->number}: " . $e->getMessage());
        }
    }

    public function saved(Order $order): void
    {
        if ($order->driver_id && $order->driver?->driver) {
            // $order->driver is User, ->driver is Driver
            event(new DriverDataSynced($order->driver->driver));
        }

        // Send status update notifications if status changed
        if ($order->wasChanged('status') && $order->customer_phone) {
            try {
                app(\App\Services\WhatsAppService::class)
                    ->sendOrderStatusUpdate($order->customer_phone, $order->status, $order->number);
                    
                Log::info("WhatsApp status update sent for order #{$order->number} - status: {$order->status}");
            } catch (\Throwable $e) {
                Log::error("Failed to send WhatsApp status update for order #{$order->number}: " . $e->getMessage());
            }
        }
    }
}
