@if ($products->isNotEmpty())
    <section class="relative isolate overflow-hidden bg-slate-50 dark:bg-slate-950 py-16 sm:py-20 lg:py-24">

        {{-- Subtle Premium Background --}}
        <div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
            <div
                class="absolute -top-40 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl dark:bg-indigo-500/10">
            </div>
            <div class="absolute top-1/3 -left-32 h-72 w-72 rounded-full bg-blue-500/5 blur-3xl"></div>
            <div class="absolute bottom-0 -right-32 h-72 w-72 rounded-full bg-violet-500/5 blur-3xl"></div>

            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(99,102,241,0.05),transparent_35%)] dark:bg-[radial-gradient(circle_at_top,rgba(99,102,241,0.08),transparent_35%)]">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Featured Section Header --}}
            <header class="mb-10 sm:mb-12 lg:mb-14">

                {{-- Eyebrow --}}
                <div class="flex items-center gap-4 mb-5">
                    <span class="h-px w-10 bg-indigo-600 dark:bg-indigo-400"></span>

                    <span
                        class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold uppercase tracking-[0.18em] text-indigo-600 dark:text-indigo-400">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-indigo-500 opacity-60"></span>
                            <span
                                class="relative inline-flex h-2 w-2 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                        </span>

                        Featured Collection
                    </span>

                    <span class="h-px flex-1 max-w-24 bg-slate-200 dark:bg-slate-800"></span>
                </div>

                {{-- Title --}}
                <h2
                    class="max-w-4xl text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black tracking-[-0.035em] leading-[1.05] text-slate-950 dark:text-white">
                    {{ $products->first()->featured_title }}
                </h2>

                {{-- Description --}}
                <p class="mt-5 max-w-2xl text-sm sm:text-base lg:text-lg leading-7 text-slate-600 dark:text-slate-400">
                    {{ $products->first()->featured_sub_title }}
                </p>

                {{-- Header Divider --}}
                <div
                    class="mt-8 h-px w-full bg-gradient-to-r from-slate-200 via-slate-200 to-transparent dark:from-slate-800 dark:via-slate-800 dark:to-transparent">
                </div>
            </header>


            {{-- Products Grid --}}
            <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 xl:gap-10">

                @foreach ($products as $product)
                    <li class="list-none group">

                        <article
                            class="relative h-full overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-[0_8px_30px_rgb(15,23,42,0.04)] dark:shadow-black/20 transition-all duration-500 ease-out hover:-translate-y-2 hover:border-indigo-200 dark:hover:border-indigo-900 hover:shadow-[0_20px_50px_rgb(15,23,42,0.12)] dark:hover:shadow-black/40">

                            {{-- Product Image --}}
                            <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">

                                <a href="#" class="block h-full w-full">

                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                        class="h-full w-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105">

                                </a>

                                {{-- Image Bottom Gradient --}}
                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-60">
                                </div>

                                {{-- Featured Badge --}}
                                <div class="absolute left-4 top-4 z-20">

                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-white/90 px-3 py-1.5 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-900 shadow-lg backdrop-blur-md dark:bg-slate-950/85 dark:text-white">

                                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>

                                        Featured
                                    </span>

                                </div>

                                {{-- Hover Overlay --}}
                                <div
                                    class="pointer-events-none absolute inset-0 bg-indigo-950/10 opacity-0 transition-opacity duration-500 group-hover:opacity-100">
                                </div>

                            </div>


                            {{-- Product Details --}}
                            <div class="flex flex-col p-5 sm:p-6">

                                {{-- Product Name --}}
                                <h3
                                    class="min-h-[3.5rem] text-base sm:text-lg font-bold leading-7 tracking-tight text-slate-900 dark:text-white">

                                    <a href="#"
                                        class="transition-colors duration-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                                        {{ $product->name }}
                                    </a>

                                </h3>


                                {{-- Product Footer --}}
                                <footer
                                    class="mt-5 flex items-end justify-between gap-4 border-t border-slate-100 pt-5 dark:border-slate-800">

                                    {{-- Price --}}
                                    <div class="min-w-0">

                                        <span
                                            class="mb-1 block text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400 dark:text-slate-500">
                                            Price
                                        </span>

                                        <span
                                            class="block text-lg sm:text-xl font-black tracking-tight text-slate-950 dark:text-white">
                                            KSH {{ number_format($product->unit_price, 2) }}
                                        </span>

                                    </div>


                                    {{-- View Product Button --}}
                                    <a href="#" aria-label="View {{ $product->name }}"
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-slate-950 text-white shadow-lg shadow-slate-950/10 transition-all duration-300 hover:bg-indigo-600 hover:shadow-indigo-600/25 dark:bg-white dark:text-slate-950 dark:hover:bg-indigo-500 dark:hover:text-white">

                                        <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>

                                    </a>

                                </footer>

                            </div>

                        </article>

                    </li>
                @endforeach

            </ul>

        </div>

    </section>
@endif
