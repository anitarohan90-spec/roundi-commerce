<?php
// app/Payments/CodGateway.php
namespace App\Payments;

use App\Models\Order;

class CodGateway
{
    public function initiate(Order $order, array $payload = []): array
    {
        $order->update([
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);

        return [
            'status'   => 'initiated',
            'message'  => 'Cash on Delivery selected',
            'redirect' => null,
            'provider' => 'cod',
        ];
    }

    public function handleCallback(array $data): Order
    {
        return Order::findOrFail($data['order_id']);
    }
}
