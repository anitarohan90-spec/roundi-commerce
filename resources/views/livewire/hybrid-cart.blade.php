<div>
    <!-- Drawer -->
    @if ($view === 'drawer')
        <div class="fixed top-0 right-0 w-full sm:w-96 max-h-screen bg-white shadow-lg z-60 flex flex-col">
            <!-- Header -->
            <div class="flex justify-between items-center px-4 py-3 border-b sticky top-0 bg-[#000000] z-10">
                <h2 class="text-lg text-white  hover:text-gray-600 font-semibold">Your Cart</h2>
                <button wire:click="closeCart" class="text-white text-lg hover:text-gray-600">&times;</button>
            </div>

            <!-- Cart Items + Totals + Checkout -->
            <div class="overflow-y-auto px-4 py-3">
                @forelse ($items as $item)
                    <div class="flex gap-3 items-center border-b py-3" wire:key="cart-item-{{ $item['product_id'] }}">

                        <img src="{{ asset('storage/' . $item['product']['image']) }}"
                            class="w-16 h-16 rounded object-cover shadow" alt="">

                        <div class="flex-1">
                            <h3 class="text-sm font-semibold">{{ $item['product']['name'] }}</h3>
                            <p class="text-xs text-gray-500">KES {{ number_format($item['unit_price'], 2) }}</p>

                            <div class="flex items-center gap-2 mt-2">
                                <button wire:click="decreaseQty({{ $item['id'] }})"
                                    class="px-2 py-1 bg-white rounded">-</button>
                                <span class="px-2">{{ $item['qty'] }}</span>
                                <button wire:click="increaseQty({{ $item['id'] }})"
                                    class="px-2 py-1 bg-white rounded">+</button>
                            </div>
                        </div>

                        <div class="flex flex-col items-end">
                            <p class="text-sm font-medium">KES {{ number_format($item['line_total'], 2) }}</p>
                            <button wire:click="removeItem({{ $item['product_id'] }})"
                                class="text-xs text-red-500 mt-1">Remove</button>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 mt-10">Your cart is empty.</p>
                @endforelse

                @if (count($items) > 0)
                    <!-- Totals -->
                    <div class="pt-4 border-t mt-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span>Subtotal</span>
                            <span>KES {{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>Tax (16%)</span>
                            <span>KES {{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-base">
                            <span>Total</span>
                            <span>KES {{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <!-- Checkout Form -->
                    <form wire:submit.prevent="placeOrder" class="space-y-3 mt-4">
                        <input type="text" wire:model="name" placeholder="Full Name"
                            class="w-full border rounded px-3 py-2 text-sm" />
                        @error('name')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror

                        <input type="text" wire:model="phone" placeholder="Phone Number"
                            class="w-full border rounded px-3 py-2 text-sm" />
                        @error('phone')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror

                        <input type="email" wire:model="email" placeholder="Email"
                            class="w-full border rounded px-3 py-2 text-sm" />
                        @error('email')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror

                        <input type="text" wire:model="shipping_address" placeholder="Shipping Address"
                            class="w-full border rounded px-3 py-2 text-sm" />
                        @error('shipping_address')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror

                        <div>
                            <label class="block text-sm font-medium">Payment Type</label>
                            <select wire:model.live="payment_type" class="w-full border rounded px-3 py-2 text-sm">
                                <option value="online">Pay Online</option>
                                <option value="cod">Cash on Delivery</option>
                            </select>
                        </div>

                        @if ($payment_type === 'online')
                            <div>
                                <label class="block text-sm font-medium">Payment Method</label>
                                <select wire:model="method" class="w-full border rounded px-3 py-2 text-sm">
                                    <option value="mpesa">M-Pesa</option>
                                    <option value="pesapal">Pesapal</option>
                                </select>
                                @error('method')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="clearCart" type="button"
                                class="flex-1 px-4 py-2 bg-white rounded hover:bg-gray-600 text-black transition">
                                Clear
                            </button>
                            {{-- Here is the change: Remove wire:click from the button --}}
                            <button type="submit"
                                class="flex-1 bg-black hover:bg-gray-600 py-2 rounded text-white font-semibold transition">
                                Place Order
                            </button>
                        </div>
                    </form>

                    <!-- Flash Messages -->
                    <div class="p-4">
                        @if (session('success'))
                            <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 border border-green-200 rounded">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="p-3 mb-4 text-sm text-red-700 bg-red-100 border border-red-200 rounded">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
