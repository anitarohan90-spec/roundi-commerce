<div>
    {{-- Check if a product is set, though in a page component this should always be true after mount --}}
    @if ($product)
        <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-xl p-6 sm:p-8">

            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-gray-900">
                    {{ $product->name }}
                </h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="aspect-[4/3] rounded-lg overflow-hidden shadow-sm">
                    <img src="{{ $product->image ? Storage::url($product->image) : Storage::url('images/fallback.png') }}"
                        alt="{{ $product->name }}" loading="lazy"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 ease-in-out">
                </div>

                <div>
                    <p class="text-xl md:text-2xl font-bold text-gray-900 mb-4">
                        KSH {{ number_format($product->unit_price, 2) }}
                    </p>

                    <p class="text-gray-700 mb-6 text-base sm:text-md leading-relaxed">
                        {{ $product->description }}
                    </p>

                    <div class="flex items-center space-x-3 mb-6">
                        <span class="text-md font-medium text-gray-700">Quantity:</span>
                        <button wire:click="decrementQty"
                            class="px-3 py-1.5 rounded-md bg-gray-100 hover:bg-gray-200 text-md font-bold transition">
                            −
                        </button>
                        <span class="text-md md:text-lg font-semibold min-w-[1rem] text-center">
                            {{ $qty }}
                        </span>
                        <button wire:click="incrementQty"
                            class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-lg font-bold transition">
                            +
                        </button>
                    </div>

                    <div class="mb-6 border-t pt-4 text-right">
                        <span class="text-md text-gray-600 font-normal">Subtotal:</span>
                        <span class="text-lg md:text-xl font-bold text-gray-900 ml-2">
                            KSH {{ number_format($product->unit_price * $qty, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-end">
                        <button wire:click="confirmAddToCart"
                            class="w-full px-6 py-3 rounded-md bg-gradient-to-r from-gray-900 to-gray-700 hover:from-gray-800 hover:to-gray-600 text-white font-semibold shadow transition">
                            Add to Cart
                        </button>
                    </div>

                    @if ($showSuccess)
                        <div x-data="{ open: true }"
                            x-init="setTimeout(() => open = false, 3000)"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-90"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-90"
                            class="mt-4 p-3 text-green-900 bg-green-100 rounded-md font-medium text-center">
                            ✅ {{ $qty }} x {{ $product->name }} added to cart!
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @else
        <p class="text-center text-red-500">Product not found.</p>
    @endif
</div>
