<?php

namespace App\Filament\Shop\Resources\OrderResource\Pages;

use App\Filament\Shop\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
{
    $order = $this->record;

    if ($order->wasChanged('status') && $order->customer_phone) {
        $newStatus = ucfirst($order->status);

        $message = "📦 Hi {$order->customer_name}, your order {$order->number} is now *{$newStatus}*.";

        app(\App\Services\WhatsAppService::class)
    ->sendTemplate($order->customer_phone, $message, $additionalArgument='value');
    }
}

}
