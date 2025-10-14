<nav
    x-data="{ open: false }"
    class="border-b border-gray-200 rounded-lg sticky top-0 z-30"
    style="background-color: {{ $background->bg_color3 ?? '#ffffff' }};"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-4">
            {{-- Logo / Brand --}}
            <div class="flex-shrink-0">
                @if ($header?->logo)
                    <img src="{{ asset('storage/logos/' . $header->logo) }}"
                         alt="{{ $header->shop_name }} Logo"
                         class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-sm" />
                @else
                 <div>
                        {{--</div> class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100
                                text-gray-500 text-center font-bold shadow-sm text-lg md:text-xl"> --}}
                        {{-- {{ strtoupper(substr($header?->shop_name ?? 'NA', 0, 2)) }} --}}
                    </div>
                @endif
            </div>

            {{-- Search (middle) --}}
            <div class="hidden sm:flex flex-1 justify-center px-6">
                <div class="relative w-full max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                    <input type="text"
                           wire:model.live="searchTerm"
                           placeholder="Search menu..."
                           class="block w-full pl-10 pr-3 py-2 border border-black rounded-md text-sm focus:ring-1 focus:ring-black" />
                </div>
            </div>

            {{-- Desktop Nav --}}
            <div class="hidden sm:flex items-center space-x-6">
                <div class="flex space-x-6 items-center justify-center">
                    <button wire:click="setCategory(null)"
                        class="pb-2 border-b-2 font-medium text-sm
                        {{ $selectedCategory === null ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        All
                    </button>
                    @foreach ($categories as $category)
                        <button wire:click="setCategory('{{ $category->slug }}')"
                            class="pb-2 border-b-2 font-medium text-sm
                            {{ $selectedCategory === $category->slug ? 'border-black text-black' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Toggle Button --}}
            <button @click="open = !open"
                class="sm:hidden p-2 rounded-md text-gray-600 hover:text-black hover:bg-gray-100 focus:outline-none">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition.opacity x-cloak class="fixed inset-0 z-40 bg-black bg-opacity-40"
         @click.self="open = false">
        <div x-trap="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed top-0 right-0 h-full w-3/4 max-w-sm bg-white shadow-xl p-6 overflow-y-auto">
            <div class="flex justify-start">
                <button @click="open = false" class="p-2 text-gray-600 hover:text-black">✕</button>
            </div>

            {{-- Search --}}
            <div class="mt-4 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </div>
                <input type="text"
                       wire:model.live="searchTerm"
                       @keydown.enter="open = false"
                       placeholder="Search menu..."
                       class="block w-full pl-10 pr-3 py-2 border border-black rounded-md text-sm focus:ring-1 focus:ring-black" />
            </div>

            {{-- Links --}}
            <div class="mt-6 space-y-2">
                <button @click="$wire.setCategory(null); open = false" class="block w-full text-left">All</button>
                @foreach ($categories as $category)
                    <button @click="$wire.setCategory('{{ $category->slug }}'); open = false"
                        class="block w-full text-left">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</nav>

