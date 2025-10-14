<div>
    @if ($show)
        <!-- Backdrop -->
        <div
    x-data="{ open: @entangle('show'), success: @entangle('showSuccess') }"
    x-show="open"
    x-transition.opacity.duration.300ms
    @modal-closed.window="setTimeout(() => $wire.closeModal(), 2000)"
    class="fixed inset-0 z-50 flex items-center justify-center px-4 sm:px-6 lg:px-8">

    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 sm:p-8
                transform transition-all duration-300 ease-out animate-fade-slide-up">

                @if ($selectedProduct)
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg  md:text-xl font-ebold tracking-tight text-gray-900">
                            {{ $selectedProduct->name }}
                        </h2>
                        <button wire:click="closeModal"
                            class="text-gray-400 hover:text-gray-600 transition-colors duration-200 text-lg leading-none">
                            ✕
                        </button>
                    </div>

                    <!-- Image -->
                    <div class="aspect-[4/3] mb-6 rounded-lg overflow-hidden shadow-sm">
                        <img src="{{ $selectedProduct->image ? Storage::url($selectedProduct->image) : Storage::url('images/fallback.png') }}"
                            alt="{{ $selectedProduct->name }}" loading="lazy"
                            class="w-full h-48 md:h-64 object-cover hover:scale-105 transition-transform duration-500 ease-in-out">
                    </div>

                    <!-- Description -->
                    <p class="text-gray-700 mb-6 text-base sm:text-md leading-relaxed">
                        {{ $selectedProduct->description }}
                    </p>

                    <!-- Price + Qty -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 space-y-4 sm:space-y-0">
                        <span class="text-md md:text-lg font-bold text-gray-900">
                            KSH {{ number_format($selectedProduct->unit_price, 2) }}
                        </span>

                        <div class="flex items-center space-x-3">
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
                    </div>

                    <!-- Success Message -->
                    @if ($showSuccess)
                        <div
                            class="p-4 mb-6 text-green-900 bg-green-100 rounded-md font-normal text-center animate-fade-in">
                            ✅ Added to cart successfully!
                        </div>
                    @endif

                    <!-- Line Total -->
                    <div class="mb-6 text-right">
                        <span class="text-sm sm:text-md text-gray-600 font-normal">Line Total:</span>
                        <span class="text-md  md:text-lg font-medium text-gray-900 ml-2">
                            KSH {{ number_format($selectedProduct->unit_price * $qty, 2) }}
                        </span>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3 sm:space-x-4">
                        <button wire:click="closeModal"
                            class="px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 rounded-md text-gray-800 bg-gray-100 hover:bg-gray-200 font-normal transition">
                            Cancel
                        </button>
                        <button wire:click="confirmAddToCart"
                            class="px-4 sm:px-5 md:px-6 py-2 sm:py-2.5 rounded-md bg-gradient-to-r from-gray-900 to-gray-700 hover:from-gray-800 hover:to-gray-600 text-white font-semibold shadow transition">
                            Add to Cart
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>







