{{-- resources/views/livewire/cart-button.blade.php --}}
<div
    x-data="{ wiggle: false }"
    @cart-quantity-updated.window="
        wiggle = true;
        setTimeout(() => wiggle = false, 500);
    "
>
    <button
        wire:click="$dispatch('cart:open')"
        class="relative p-2 bg-[#000000] hover:bg-[#5b5c5e] rounded-full transition-colors duration-200"
        :class="{ 'animate-bounce': wiggle }"
        aria-label="Open shopping cart"
    >
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-white">
            <circle cx="8" cy="21" r="1"></circle>
            <circle cx="19" cy="21" r="1"></circle>
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
        </svg>

        @if ($count > 0)
            <span class="absolute -top-2 -right-2 bg-white text-[#000000] text-xs rounded-full w-6 h-6 flex items-center justify-center font-semibold border-2 border-[#000000]">
                {{ $count }}
            </span>
        @endif
    </button>
</div>
