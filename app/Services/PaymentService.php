<?php
// app/Services/PaymentService.php
namespace App\Services;

use App\Models\Order;
use App\Payments\CodGateway;
use App\Payments\MpesaGateway;
use App\Payments\PesapalGateway;

class PaymentService
{
    public function for(string $method)
    {
        return match ($method) {
            'mpesa'   => app(MpesaGateway::class),
            'pesapal' => app(PesapalGateway::class),
            'cod'     => app(CodGateway::class),
            default   => throw new \InvalidArgumentException("Unsupported method: $method"),
        };
    }

    public function start(Order $order, string $method, array $payload = []): array
    {
        return $this->for($method)->initiate($order, $payload);
    }

    public function handleCallback(string $method, array $data): Order
    {
        return $this->for($method)->handleCallback($data);
    }
}
