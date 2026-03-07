<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class CheckoutService
{
    public function __construct(
        protected PaymentService $payments,
        protected CartService $cartService,
        protected WhatsAppService $whatsapp,
    ) {}

    /**
     * Create a new order from cart items.
     */
    public function createOrder($user, Collection $cartItems, array $checkoutData): Order
    {
        if (empty($checkoutData['payment_method'])) {
            throw new \InvalidArgumentException("Payment method is required to create an order.");
        }

        $cart = $this->cartService->getActiveCart();

        return DB::transaction(function () use ($user, $cartItems, $checkoutData, $cart) {
            $subtotal = $cartItems->sum(fn($item) => $item['unit_price'] * $item['qty']);
            $tax      = round($subtotal * 0.16, 2);
            $total    = $subtotal + $tax;

            if (empty($checkoutData['email']) && !$user) {
                throw new \RuntimeException('Email is required to create an order.');
            }

            $order = Order::create([
                'user_id'          => $user?->id,
                'cart_id'          => $cart->id,
                'name'             => $user?->name ?? $checkoutData['name'] ?? 'Guest',
                'email'            => $user?->email ?? $checkoutData['email'],
                'phone'            => $checkoutData['phone'] ?? $user?->phone,
                'shipping_address' => $checkoutData['shipping_address'] ?? $user?->address,
                'number'           => 'ORD-' . Str::upper(Str::random(6)),
                'subtotal'         => $subtotal,
                'tax'              => $tax,
                'total'            => $total,
                'status'           => 'pending',
                'payment_method'   => $checkoutData['payment_method'],
            ]);

            $this->createOrderItems($order, $cartItems);

            return $order;
        });
    }

    /**
     * Store order items.
     */
    protected function createOrderItems(Order $order, Collection $cartItems): void
    {
        foreach ($cartItems as $item) {
            $lineTotal = $item['unit_price'] * $item['qty'];

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item['product_id'],
                'qty'        => $item['qty'],
                'unit_price' => $item['unit_price'],
                'total'      => $lineTotal,
            ]);
        }
    }



    /**
     * ✨ CHANGED: The method signature is now much cleaner.
     * We removed unused parameters `$cartItems` and `$payload`.
     * The service is responsible for getting the cart items itself.
     */
    public function process($user, array $checkoutData): array
    {
        $cartItems = $this->cartService->getCartItems();

        if ($cartItems->isEmpty()) {
            throw new \RuntimeException('Cart is empty. Cannot checkout.');
        }

        // ✨ The collection needs to be converted to an array for createOrder
        /** @var \App\Models\CartItem[] $cartItems */
        $cartItemsArray = collect($cartItems)->map(fn($i) => [
            'product_id' => $i->product_id,
            'qty'        => (int) $i->qty,
            'unit_price' => (float) $i->unit_price,
        ]);


        return DB::transaction(function () use ($user, $cartItemsArray, $checkoutData) {
            // 1. Create Order
            // ✨ Pass the array version of cart items
            $order = $this->createOrder($user, $cartItemsArray, $checkoutData);

            // 2. Clear Cart (This service already does this, which is great)
            $this->cartService->clearCart();

            // 3. Start Payment
            $paymentResponse = $this->payments->start(
                $order,
                $checkoutData['payment_method'],
                $checkoutData
            );

            // 4. Send WhatsApp notifications
            $this->notifyAdmin($order);
            $this->notifyCustomer($order);

            return [
                'order'   => $order->toArray(), // Return as array for consistency
                'payment' => $paymentResponse,
            ];
        });
    }

    /**
     * Notify shop owner about new order via WhatsApp.
     */
    protected function notifyAdmin(Order $order): void
    {
        try {
            $shopOwner = $order->shop?->owner;
            
            if (!$shopOwner || empty($shopOwner->phone)) {
                Log::warning("WhatsApp shop owner notification skipped: no shop owner or owner phone found for shop ID: {$order->shop_id}");
                return;
            }

            $ownerName = $shopOwner->name ?? 'Shop Owner';
            $shopName = $order->shop?->name ?? 'Your Shop';
            
            $msg = "🛒 *New Order Alert - {$shopName}*\n\n"
                . "Order #{$order->number}\n"
                . "Customer: {$order->name} ({$order->phone})\n"
                . "Total: KES {$order->total}\n"
                . "Payment: " . strtoupper($order->payment_method) . "\n\n"
                . "Please check your admin panel for details.";
                
            $this->whatsapp->sendTemplate($shopOwner->phone, $msg, 'new_order_notification');
            
            Log::info("WhatsApp notification sent to shop owner: {$ownerName} ({$shopOwner->phone}) for order #{$order->number}");
            
        } catch (Throwable $e) {
            Log::error('WhatsApp shop owner notification failed for order #' . $order->number . ': ' . $e->getMessage());
        }
    }

    /**
     * Notify customer via WhatsApp.
     */
    protected function notifyCustomer(Order $order): void
    {
        if (empty($order->phone)) {
            return;
        }

        try {
            $msg = "✅ Thank you {$order->name} for your order!\n\n"
                . "Order Number: {$order->number}\n"
                . "Total: KES {$order->total}\n"
                . "Payment Method: " . strtoupper($order->payment_method) . "\n\n"
                . "We’ll process your order shortly. Thank you for shopping with us!";

            $this->whatsapp->sendTemplate($order->phone, $msg, 'order_confirmation');
        } catch (Throwable $e) {
            Log::error("WhatsApp customer notification failed: " . $e->getMessage());
        }
    }
}


