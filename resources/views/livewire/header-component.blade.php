<div style="background-color: {{ $background->bg_color4 ?? '#ffffff' }}"
    class="mx-auto w-full max-w-7xl rounded-2xl border md:mt-2 mb-0.5 shadow-md hover:shadow-lg transition duration-300 pt-1 pb-6 ease-in-out px-4 sm:px-6 lg:px-8">

    <div class="grid grid-cols-1 md:grid-cols-4 gap-0 md:gap-10 pt-4 md:pt-14 pb-4 text-center md:text-left">

        {{-- Column 1 & 2: Branding + Description (span 2 columns) --}}
        <div class="md:col-span-2 -mt-2 space-y-6 flex flex-col items-center md:items-start p-4 md:p-0">
            {{-- Shop Branding --}}
            <div class="flex items-center justify-center md:justify-start gap-4">

                <div class="flex-shrink-0 md:-mt-4">
                    <livewire:navigation-logo-header />
                </div>

                <div>
                    <h1
                        class="flex items-center justify-center md:justify-start gap-2 text-lg md:text-2xl font-bold text-gray-900 leading-tight">
                        {{ $header->shop_name }}
                        <svg class="w-5 h-5 text-green-600 hidden md:block" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </h1>
                    <div
                        class="flex items-center -ml-8 mt-4 md:mt-1 md:ml-0 justify-center md:justify-start text-sm md:text-base text-green-600 font-medium ">
                        <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        {{ $header->status_text }}
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <p class="text-sm md:text-base text-gray-600 leading-relaxed font-medium md:items-start ml-2  max-w-sm">
                {{ $header->description }}
            </p>
        </div>

        {{-- Column 3: Contact Details --}}
        <div class="space-y-3 text-sm md:text-base text-gray-700 flex flex-col items-center md:items-start p-4 md:p-0">
            <div class="md:-mt-4">
                <h4 class="text-sm md:text-lg font-bold text-gray-900 leading-relaxed max-w-2xl">
                    {{ $header->contact_title }}
                </h4>
            </div>


            @if ($header->address)
                <div class="flex items-center justify-center md:justify-start">
                    <svg class="w-5 h-5 mr-2 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12
                                 a8 8 0 0 1 16 0Z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <a href="https://maps.app.goo.gl/BLYPeMqiqe3YxcUw7" target="_blank"
                        class="hover:text-gray-900 transition-colors">
                        {{ $header->address }}
                    </a>
                </div>
            @endif


            @if ($header->instagram)
                <div class="flex items-center justify-center md:justify-start">
                    <svg class="w-5 h-5 mr-2 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8
                                 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" x2="17.5" y1="6.5" y2="6.5"></line>
                    </svg>
                    <a href="https://instagram.com/{{ $header->instagram }}" target="_blank"
                        class="hover:text-gray-900 transition-colors break-all">
                        {{ $header->instagram }}
                    </a>
                </div>
            @endif

            @if ($header->phone)
                <div class="flex items-center justify-center md:justify-start">
                    <svg class="w-5 h-5 mr-2 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                                 19.79 19.79 0 0 1-8.63-3.07
                                 19.5 19.5 0 0 1-6-6
                                 19.79 19.79 0 0 1-3.07-8.67
                                 A2 2 0 0 1 4.11 2h3a2 2 0
                                 1 2 1.72c.27.9.49 1.82.7 2.81
                                 a2 2 0 0 1-.45 1.7L5.7 11.66
                                 a11 11 0 0 0 4.76 4.76l1.77-1.77
                                 a2 2 0 0 1 1.7-.45 12.84 12.84
                                 0 0 1 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <a href="tel:{{ $header->phone }}" class="hover:text-gray-900 transition-colors">
                        {{ $header->phone }}
                    </a>
                </div>
            @endif

            @if ($header->website)
                <div class="flex items-center justify-center md:justify-start">
                    <svg class="w-5 h-5 mr-2 text-gray-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M2 12h20"></path>
                    </svg>
                    <a href="https://{{ $header->website }}" target="_blank"
                        class="hover:text-gray-900 transition-colors break-all">
                        {{ $header->website }}
                    </a>
                </div>
            @endif
        </div>

        {{-- Column 4: Cart --}}
        <div class="flex justify-center md:justify-end p-4 md:p-0 md:-mt-4">
            <livewire:cart-button />
        </div>
    </div>
</div>
