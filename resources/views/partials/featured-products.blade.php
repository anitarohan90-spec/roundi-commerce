{{-- @if ($products->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-10">

        {{-- ✅ Show the title/subtitle only once
        <div class="mb-6 text-left">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
                {{ $products->first()->featured_title }}
            </h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                {{ $products->first()->featured_sub_title }}
            </p>
        </div>

        {{-- ✅ Products Grid 
        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($products as $product)
                <li class="list-none col-span-1">
                    <article class="relative overflow-hidden h-full flex flex-col rounded">
                        <div class="relative group w-full overflow-hidden bg-secondary aspect-square rounded">
                            <a href="#">
                                <img alt="{{ $product->name }}" src="{{ asset('storage/' . $product->image) }}"
                                    class="absolute top-0 left-0 z-10 w-full h-full object-cover object-center transition-opacity duration-300 ease-in-out">
                            </a>
                        </div>
                        <div class="p-3 space-y-1 flex flex-col text-left">
                            <h2 class="text-sm font-normal text-gray-700 hover:text-gray-900">
                                <a href="#">{{ $product->name }}</a>
                            </h2>
                            <footer class="text-sm font-bold text-gray-800">
                                ${{ number_format($product->unit_price, 2) }}
                            </footer>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>

    </section>
@endif --}}
