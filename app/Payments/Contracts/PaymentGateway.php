<?php
// app/Payments/Contracts/PaymentGateway.php
namespace App\Payments\Contracts;

use App\Models\Order;

interface PaymentGateway
{
    /** Start payment and return a next action (redirect url or pending token) */
    public function initiate(Order $order, array $payload = []): array;

    /** Handle provider callback/webhook and return updated order */
    public function handleCallback(array $data): Order;

    /** Optionally query payment status by provider ref */
    public function query(Order $order): array;

}
