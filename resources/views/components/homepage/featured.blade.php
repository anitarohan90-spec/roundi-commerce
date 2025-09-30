<div class="bg-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-2xl font-bold mb-6">Featured Products</h2>

        @if($products->isEmpty())
            <p class="text-gray-500">No featured products available right now.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-between hover:shadow-lg transition">
                        <div>
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-40 object-cover rounded mb-3">
                            @endif

                            <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-2">KES {{ number_format($product->price, 2) }}</p>
                        </div>

                        <button
                            wire:click="$emit('add-to-cart', {{ $product->id }})"
                            class="mt-3 bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 text-sm">
                            Add to Cart
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
