<div>
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow rounded-lg p-6 mt-6">
    <h1 class="text-2xl font-bold text-green-600 mb-4">
        🎉 Order Placed Successfully!
    </h1>

    <p class="mb-6">Thank you <strong>{{ $order->customer->name }}</strong>!
    Your order <strong>#{{ $order->number }}</strong> has been placed.</p>

    <div class="space-y-2 text-gray-700">
        <p><strong>Subtotal:</strong> KES {{ number_format($order->subtotal, 2) }}</p>

        @if ($order->discount_code && $order->discount_amount > 0)
            <p>
                <strong>Discount ({{ $order->discount_code }}):</strong>
                -KES {{ number_format($order->discount_amount, 2) }}
            </p>
        @endif

        <p><strong>Delivery Fee:</strong> KES {{ number_format($order->delivery_fee, 2) }}</p>
        <hr>
        <p class="text-lg font-bold">
            Total: KES {{ number_format($order->total, 2) }}
        </p>
    </div>

    <div class="mt-6">
        <h2 class="text-lg font-semibold">Delivery Address</h2>
        <p>{{ $order->delivery_address }}, {{ $order->delivery_area }}, {{ $order->delivery_city }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('shop.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Continue Shopping
        </a>
    </div>
</div>
@endsection
</div>
