<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <img src="{{ asset('storage/' . $product->image) }}" 
             alt="{{ $product->name }}" 
             class="w-full h-96 object-cover">

        <div class="p-6">
            <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
            <p class="text-gray-700 mb-4">{{ $product->description }}</p>

            <span class="text-xl font-semibold text-green-600">
                ${{ number_format($product->price, 2) }}
            </span>

            <div class="mt-6">
                <button wire:click="$emit('addToCart', {{ $product->id }})"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>

