<div class="font-sans antialiased bg-gray-100 min-h-screen py-10">
    <div class="w-full max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-6 md:p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Search Our Products</h1>

        <!-- Search Input Section -->
        <div class="relative mb-8">
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>

            <input
                type="text"
                placeholder="Search by product name, description, or category..."
                class="w-full border-gray-300 rounded-lg pl-12 pr-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                wire:model.live.debounce.300ms="search"
            />
        </div>

        <!-- Results Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($products as $product)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="p-5">
                        <div class="flex justify-between items-start">
                             <h3 class="font-bold text-xl text-gray-800 mb-2">{{ $product->name }}</h3>
                             <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($product->description, 100) }}</p>
                        <p class="font-semibold text-lg text-green-600">${{ number_format($product->unit_price, 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 p-6 text-center text-black bg-white rounded-lg">
                    <p class="text-lg">No products found matching your search.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Links -->
        @if($products->hasPages())
        <div class="mt-8">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>


