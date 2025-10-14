 {{-- The wire:click on the parent div has been removed --}}
 {{-- <div
     class="cursor-pointer bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition duration-300"
     wire:click="$dispatch('open-product-modal', { productId: {{ $product->id }} })"
     >

     <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
         <img src="{{ $product->image ? Storage::url($product->image) : Storage::url('images/fallback.png') }}"
             loading="lazy" alt="{{ $product->name }}"
             class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" />
     </div>

     <div class="p-4">
         <h3 class="font-medium text-md md:text-lg mb-2 text-gray-900 hover:text-gray-700 transition-colors">
             {{ $product->name }}
         </h3>
         <p class="text-sm md:text-base mb-4 line-clamp-2 text-gray-600">
             {{ $product->description }}
         </p>

         <div class="flex items-center justify-between">
             <span class="text-md md:text-lg font-bold text-gray-900">
                 KSH {{ number_format($product->unit_price, 2) }}
             </span>
             Keep the wire:click.stop on the button
             <button wire:click.stop="$dispatch('open-product-modal', { productId: {{ $product->id }} })"
                 class="bg-black hover:bg-gray-700 text-white px-4 py-2 md:px-5 md:py-2.5 rounded-xl font-normal text-sm md:text-base transition-colors duration-300">
                 Add to Cart
             </button>
         </div>
     </div>
 </div> --}}

 <div
    class="cursor-pointer bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden hover:shadow-lg transition duration-300"

    {{-- NEW: Clicking the card itself now adds the item with qty 1, not opening a modal --}}
    wire:click="$dispatch('cart:add', { productId: {{ $product->id }}, qty: 1 })"
>

    <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
        <img src="{{ $product->image ? Storage::url($product->image) : Storage::url('images/fallback.png') }}"
            loading="lazy" alt="{{ $product->name }}"
            class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" />
    </div>

    <div class="p-4">
        <h3 class="font-medium text-md md:text-lg mb-2 text-gray-900 hover:text-gray-700 transition-colors">
            {{ $product->name }}
        </h3>
        <p class="text-sm md:text-base mb-4 line-clamp-2 text-gray-600">
            {{ $product->description }}
        </p>

        <div class="flex items-center justify-between">
            <span class="text-md md:text-lg font-bold text-gray-900">
                KSH {{ number_format($product->unit_price, 2) }}
            </span>

            {{-- NEW: Clicking the button also adds the item with qty 1 --}}
            {{-- wire:click.stop prevents the event from propagating to the parent div's wire:click --}}
            <button
                wire:click.stop="$dispatch('cart:add', { productId: {{ $product->id }}, qty: 1 })"
                class="bg-black hover:bg-gray-700 text-white px-4 py-2 md:px-5 md:py-2.5 rounded-xl font-normal text-sm md:text-base transition-colors duration-300">
                Add to Cart
            </button>
        </div>
    </div>
</div>
