@props(['products' => null, 'shop' => null])

@if(!empty($products) && $products->isNotEmpty())
<section class="relative w-full my-12 overflow-hidden rounded-3xl bg-slate-950/40 backdrop-blur-2xl border border-white/[0.05] shadow-2xl isolate ring-1 ring-white/[0.02]">
    <!-- Ambient Background Mesh/Glows -->
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-900/20 via-slate-950/0 to-slate-950/0 -z-10 pointer-events-none"></div>
    <div class="absolute -top-32 -left-32 w-[30rem] h-[30rem] bg-indigo-500/10 rounded-full blur-[100px] -z-10 pointer-events-none transition-transform duration-1000 ease-in-out"></div>
    <div class="absolute -bottom-32 -right-32 w-[30rem] h-[30rem] bg-purple-500/10 rounded-full blur-[100px] -z-10 pointer-events-none"></div>

    <div class="px-6 py-8 sm:px-10 sm:py-12">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-10 pb-6 border-b border-white/[0.06]">
            <div class="space-y-4 max-w-2xl">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 shadow-inner">
                    <!-- Modern Ping Animation -->
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    <span class="text-xs font-semibold text-indigo-300 uppercase tracking-widest">Curated Spotlight</span>
                </div>
                
                <!-- Title & Description -->
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-br from-white via-slate-200 to-slate-500 font-['Outfit']">
                        Featured Collection
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-400 font-medium leading-relaxed">
                        Hand-picked engineering-grade selections powered by real-time admin highlights.
                    </p>
                </div>
            </div>
            
            <!-- Metadata / Count -->
            <div class="hidden sm:flex items-center justify-center h-fit">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900/60 border border-white/[0.05] shadow-sm text-sm font-medium text-slate-300 backdrop-blur-md">
                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>
                        {{ $products->count() }} Featured Item{{ $products->count() > 1 ? 's' : '' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Featured Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($products as $product)
                <!-- Wrapper added for micro-interactions without touching Livewire component internals -->
                <div class="group relative transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-2xl hover:shadow-indigo-500/10 rounded-2xl">
                    <livewire:product-card :shop="$shop" :product="$product" :key="'featured-item-' . $product->id" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif