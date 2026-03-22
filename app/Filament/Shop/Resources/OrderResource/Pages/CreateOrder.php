<?php

namespace App\Filament\Shop\Resources\OrderResource\Pages;

use App\Filament\Shop\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function afterSave(): void
    {
        $order = $this->record;

        if ($order->wasChanged('status') && $order->customer_phone) {
            try {
                app(\App\Services\WhatsAppService::class)
                    ->sendOrderStatusUpdate($order->customer_phone, $order->status, $order->number);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Failed to send WhatsApp status update from CreateOrder: " . $e->getMessage());
            }
        }
    }
}
