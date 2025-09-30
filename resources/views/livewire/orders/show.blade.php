
<div>
{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-3xl mx-auto px-6">

        {{-- Confirmation Card --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
            <div class="flex justify-center mb-6">
                <div class="bg-green-100 text-green-600 w-16 h-16 flex items-center justify-center rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800">Thank you for your order!</h1>
            <p class="mt-2 text-gray-600">
                Your order <span class="font-semibold text-gray-800">#{{ $order->number }}</span>
                has been placed successfully.
            </p>

            <div class="mt-6 flex justify-center">
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' :
                       ($order->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700') }}">
                    Status: {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        {{-- Order Details --}}
        <div class="mt-10 bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Order Details</h2>

            <ul class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <li class="flex justify-between items-center py-4">
                        <div>
                            <p class="font-medium text-gray-800">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold text-gray-700">
                            {{ number_format(($item->quantity * $item->unit_price) / 100, 2) }} KES
                        </p>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6 border-t pt-4 space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>{{ number_format($order->subtotal / 100, 2) }} KES</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery</span>
                    <span>Free</span>
                </div>
                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span>{{ number_format($order->total / 100, 2) }} KES</span>
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="mt-8 bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Shipping Information</h2>
            <p><span class="font-semibold">Name:</span> {{ $order->customer_name }}</p>
            <p><span class="font-semibold">Email:</span> {{ $order->customer_email }}</p>
            <p><span class="font-semibold">Phone:</span> {{ $order->customer_phone }}</p>
            <p><span class="font-semibold">Address:</span> {{ $order->customer_address }}</p>
        </div>

        {{-- Actions --}}
        <div class="mt-10 flex justify-center gap-4">
            <a href="{{ url('/') }}"
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                Continue Shopping
            </a>
            <a href="{{ route('orders.index') }}"
               class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                View My Orders
            </a>
        </div>
    </div>
</div>
@endsection
</div>
