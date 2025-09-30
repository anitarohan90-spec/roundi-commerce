<x-filament::page>
    <div class="space-y-6">
        {{-- <h2 class="text-2xl font-bold">Welcome, {{ Auth::user()->name }}</h2> --}}

        {{-- Stats Overview --}}

        {{-- This is the CORRECT way to render the widgets --}}
        {{-- <x-filament-widgets::widgets :widgets="$this->getHeaderWidgets()" /> --}}

        {{-- Quick Links to Manage Shop --}}
        {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('filament.shop.resources.products.index') }}"
                class="p-4 bg-black rounded-lg shadow hover:bg-gray-50">
                Manage Products
            </a>

            <a href="{{ route('filament.shop.resources.categories.index') }}"
                class="p-4 bg-white rounded-lg shadow hover:bg-gray-50">
                Manage Categories
            </a>

            <a href="{{ route('filament.shop.resources.headers.index') }}"
                class="p-4 bg-white rounded-lg shadow hover:bg-gray-50">
                Edit Header
            </a>
        </div> --}}
    </div>
</x-filament::page>
