<div class="min-h-screen font-['Outfit']" x-data="{ isCartOpen: false }">

    <livewire:header-component :shop="$shop" />
    <livewire:moving-words :shop="$shop" />

    <!-- Navigation -->
    <x-homepage.navigation
        :categories="$categories"
        :selected-category="$selectedCategory"
        :background="$background"
        :header="$header"
    />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- ✅ Featured Articles / Products Spotlight Section --}}
        @if (empty($searchTerm) && !empty($featuredProducts) && $featuredProducts->isNotEmpty())
            <x-homepage.featured :products="$featuredProducts" :shop="$shop" />
        @endif

        {{-- ✅ Single Category View --}}
        @if ($selectedCategory)
            @if (!empty($products) && $products->isEmpty() && $searchTerm)
                <x-homepage.no-results :term="$searchTerm" />
            @elseif(!empty($products))
                <section class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-800">
                        {{ $activeCategoryName }}
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                        @foreach ($products as $product)
                            <livewire:product-card :shop="$shop" :product="$product" :key="'product-' . $product->id" />
                        @endforeach
                    </div>
                    {{ $products->links() }}
                </section>
            @endif

        {{-- ✅ All Categories View --}}
        @else
            @if (!empty($allProductsByCategory) && $allProductsByCategory->isEmpty() && $searchTerm)
                <x-homepage.no-results :term="$searchTerm" />
            @elseif(!empty($allProductsByCategory))
                <div class="category-grid">
                    @foreach ($allProductsByCategory as $category)
                        <div class="category-item mb-12">
                            <h2 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h2>
                            <div class="product-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                                @foreach ($category->products as $product)
                                    <livewire:product-card :shop="$shop" :product="$product" :key="'all-product-' . $product->id" />
                                @endforeach

                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif(!empty($products))
                <section class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-800">All Products</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                        @foreach ($products as $product)
                            <livewire:product-card :shop="$shop" :product="$product" :key="'product-' . $product->id" />
                        @endforeach
                    </div>
                    {{ $products->links() }}
                </section>
            @endif
        @endif

    </main>

    <!-- Product Modal -->
    <livewire:product-modal :shop="$shop" lazy />
</div>
