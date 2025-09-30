<div class="max-w-4xl mx-auto py-12 px-6">
    <!-- Banner -->
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-green-600">🎉 Order Placed Successfully!</h1>
        <p class="mt-2 text-gray-600">Thank you for your purchase. Your order details are below.</p>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <span class="font-medium text-gray-700">Order Number:</span>
                <p class="text-gray-900">#{{ $order->number }}</p>
            </div>
            <div>
                <span class="font-medium text-gray-700">Date:</span>
                <p class="text-gray-900">{{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <div>
                <span class="font-medium text-gray-700">Total:</span>
                <p class="text-gray-900">KES {{ number_format($order->total, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Customer Information</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="font-medium text-gray-700">Name:</span>
                <p class="text-gray-900">{{ $order->customer_name }}</p>
            </div>
            <div>
                <span class="font-medium text-gray-700">Email:</span>
                <p class="text-gray-900">{{ $order->customer_email }}</p>
            </div>
            <div>
                <span class="font-medium text-gray-700">Phone:</span>
                <p class="text-gray-900">{{ $order->customer_phone }}</p>
            </div>
            <div>
                <span class="font-medium text-gray-700">Shipping Address:</span>
                <p class="text-gray-900">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>

    <!-- Ordered Items -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Items Ordered</h2>
        <div class="divide-y">
            @foreach ($order->items as $item)
                <div class="flex items-center justify-between py-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/' . $item->product->image) }}"
                             alt="{{ $item->product->name }}"
                             class="w-16 h-16 rounded object-cover shadow">
                        <div>
                            <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                            <p class="text-gray-500 text-sm">KES {{ number_format($item->unit_price, 2) }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm">Qty: {{ $item->qty }}</p>
                        <p class="font-semibold">KES {{ number_format($item->line_total, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ url('/') }}"
           class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
           Continue Shopping
        </a>

        <!-- Print Button -->
        <button onclick="window.print()"
            class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            Print Invoice
        </button>

        <!-- Download PDF (optional, backend needed) -->
        <a href="{{ route('orders.invoice.pdf', $order->id) }}"
           class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
           Download PDF
        </a>
    </div>
</div>





