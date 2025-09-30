@php
    $background = $background ?? \App\Models\BackgroundColor::first();
@endphp

@if ($background)
    @php
        $footer = $footers->first();
    @endphp

    @if ($footer)
        <footer
            class="w-full shadow-md rounded-lg"
            style="background-color: {{ $background->bg_color2 }};"
        >
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between px-4 sm:px-6 lg:px-8 py-3 sm:py-4 gap-4">

                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="https://www.ribaru-mins.com" class="flex items-center space-x-2">
                        <img
                            src="{{ asset('storage/logos/ribaru-mins.svg') }}"
                            alt="Site Logo"
                            class="h-10 sm:h-12 md:h-14 lg:h-16 w-auto rounded-full object-contain"
                        >
                    </a>
                </div>

                {{-- Footer Text --}}
                <div class="text-center sm:text-right w-full sm:w-auto">
                    <p class="text-xs sm:text-sm md:text-base text-black font-medium">
                        © {{ date('Y') }} Terms and Conditions
                        {{-- {{ $footer->footer_text }} --}}
                    </p>
                </div>
            </div>
        </footer>
    @endif
@endif

