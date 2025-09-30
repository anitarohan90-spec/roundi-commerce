<div>
    <div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-3xl mx-auto px-6">
        {{-- Confirmation --}}
        <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
            <div class="flex justify-center mb-6">
                <div class="bg-green-100 text-green-600 w-16 h-16 flex items-center justify-center rounded-full">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Thank you for your order!</h1>
            <p class="mt-2 text-gray-600">
                Your order <span class="font-semibold">#{{ $order->number }}</span> has been placed successfully.
            </p>
        </div>

        {{-- Order details --}}
        <div class="mt-10 bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">Order Details</h2>
            <ul class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <li class="flex justify-between py-4">
                        <div>
                            <p class="font-medium">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                        </div>
                        <p class="font-semibold">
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
                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span>{{ number_format($order->total / 100, 2) }} KES</span>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
