<?php

namespace App\Services;

use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected ?string $token;
    protected ?string $phoneId;
    protected ?string $fromNumber;
    protected ?string $baseUrl;

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->phoneId = config('services.whatsapp.phone_id');
        $this->fromNumber = config('services.whatsapp.from');
        $this->baseUrl = $this->phoneId ? "https://graph.facebook.com/v18.0/{$this->phoneId}/messages" : null;
    }

    /**
     * Send a WhatsApp template message.
     *
     * @param string $to The recipient's phone number
     * @param string $template The name of the pre-approved template
     * @param string $message The message text to use in the template
     * @return \Illuminate\Http\Client\Response|bool
     */
    public function sendTemplate(string $to, string $template, string $message): \Illuminate\Http\Client\Response|bool
    {
        try {
            $response = Http::withToken($this->token)
                ->post($this->baseUrl, [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'template',
                    'template' => [
                        'name' => $template,
                        'language' => ['code' => 'en_US'],
                        'components' => [
                            [
                                'type' => 'body',
                                'parameters' => [
                                    ['type' => 'text', 'text' => $message],
                                ],
                            ],
                        ],
                    ],
                ]);

            // Optional: Throw an exception if the response status is a 4xx or 5xx error.
            $response->throw();

            return $response;

        } catch (RequestException $e) {
            // Log the error for debugging purposes.
            Log::error('WhatsApp API request failed', [
                'status' => $e->response->status() ?? 'N/A',
                'message' => $e->getMessage(),
                'response' => $e->response->json() ?? 'N/A',
            ]);

            // You could also throw a custom exception here or simply return false.
            return false;
        }
    }

    /**
     * Send an order status update with dynamic templates.
     */
    public function sendOrderStatusUpdate(string $to, OrderStatus $status, string $orderNumber)
    {
        $map = [
            OrderStatus::PENDING => ['template' => 'order_pending', 'message' => "✅ Order #{$orderNumber} received! We’re processing it."],
            OrderStatus::PROCESSING => ['template' => 'order_processing', 'message' => "⏳ Order #{$orderNumber} is being processed."],
            OrderStatus::PAID => ['template' => 'order_paid', 'message' => "💳 Payment confirmed for Order #{$orderNumber}."],
            OrderStatus::ASSIGNED => ['template' => 'order_assigned', 'message' => "👨‍💼 Order #{$orderNumber} has been assigned to a driver."],
            OrderStatus::ENROUTE => ['template' => 'order_enroute', 'message' => "🚚 Order #{$orderNumber} is on the way to you."],
            OrderStatus::SHIPPED => ['template' => 'order_shipped', 'message' => "📦 Order #{$orderNumber} has been shipped."],
            OrderStatus::DELIVERED => ['template' => 'order_delivered', 'message' => "🎉 Order #{$orderNumber} has been delivered. Enjoy your purchase!"],
            OrderStatus::COMPLETED => ['template' => 'order_completed', 'message' => "✅ Order #{$orderNumber} has been completed successfully."],
            OrderStatus::CANCELLED => ['template' => 'order_cancelled', 'message' => "❌ Order #{$orderNumber} has been cancelled."],
        ];

        $data = $map[$status->value] ?? [
            'template' => 'order_update',
            'message' => "ℹ️ Update for Order #{$orderNumber}.",
        ];

        return $this->sendTemplate($to, $data['template'], $data['message']);
    }
}
