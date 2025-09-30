<div>
    <h2>Thank you for your order, {{ $order->user->name }}!</h2>
    <p>Your order #{{ $order->id }} has been placed successfully.</p>

    <ul>
        @foreach ($order->items as $item)
            <li>{{ $item->product->name }} (x{{ $item->quantity }})</li>
        @endforeach
    </ul>

    <p>Total: ${{ number_format($order->total, 2) }}</p>

    <p>Thank you for shopping with us!</p>

    <p>Best regards,<br>
        The {{ config('app.name') }} Team</p>
</div>
