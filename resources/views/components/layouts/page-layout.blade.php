<!DOCTYPE html>
<html lang="en">

<head>
    {{-- ✅ Basic Meta --}}
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    {{-- ✅ SEO & Social --}}
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $description ?? 'Welcome to ' . config('app.name') }}" />
    <meta name="keywords" content="{{ $keywords ?? config('app.name') . ', ecommerce, shop' }}" />
    <meta name="author" content="{{ $author ?? config('app.name') }}" />

    {{-- Open Graph / Facebook --}}
    <meta property="og:title" content="{{ $title ?? config('app.name') }}" />
    <meta property="og:description" content="{{ $description ?? 'Welcome to ' . config('app.name') }}" />
    <meta property="og:image" content="{{ $ogImage ?? asset('images/og-default.jpg') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $title ?? config('app.name') }}" />
    <meta name="twitter:description" content="{{ $description ?? 'Welcome to ' . config('app.name') }}" />
    <meta name="twitter:image" content="{{ $ogImage ?? asset('images/og-default.jpg') }}" />

    {{-- ✅ Styles --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen flex flex-col antialiased bg-gray-50 text-gray-900">

    @php
        $background = $background ?? \App\Models\BackgroundColor::first();
    @endphp

    <div class="flex-grow"
        @if ($background) style="background-color: {{ $background->bg_color }};" @endif>
        <main class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @yield('content')
        </main>
    </div>

    {{-- ✅ Footer (optional global) --}}
    <footer class="bg-gray-900 text-gray-300 text-center py-2 mt-auto">
        {{-- <footer
            class="w-full shadow-md rounded-lg"
            style="background-color: {{ $background->bg_color }};"
        > --}}
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between px-4 sm:px-6 lg:px-8  gap-4">

            {{-- Logo --}}
            <div class="flex items-center">
                <a href="https://www.ribaru-mins.com" class="flex items-center space-x-2">
                    <img src="{{ asset('storage/logos/ribaru-mins.svg') }}" alt="Site Logo"
                        class="h-10 sm:h-12 md:h-14 lg:h-16 w-auto rounded-full object-contain">
                </a>
            </div>

            {{-- Footer Text --}}
            <div class="text-center sm:text-right w-full sm:w-auto">
                <p class="text-xs sm:text-sm md:text-base text-white font-medium">
                    © {{ date('Y') }} {{ config('app.name') }}. Terms and Conditions
                </p>
            </div>
        </div>

    </footer>

    {{-- ✅ Scripts --}}
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ✅ SweetAlert Toast Listener
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', ({
                message,
                type = 'success'
            }) => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type,
                    title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            });
        });

        // ✅ Confirm Delete / Remove Item
        function confirmRemove(itemId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('removeItem', {
                        id: itemId
                    });
                }
            });
        }

        // ✅ Handle Livewire token expiration gracefully
        Livewire.onError((status, message) => {
            if (status === 419) {
                console.error("⚠️ Livewire CSRF token expired. Reloading...");
                window.location.reload();
            }
        });
    </script>


    <script>
        window.RoundiTrackerConfig = {
            trackerUrl: 'http://roundi_tracker.test',
            trackInternal: true,
            trackOutbound: true,
            debug: false
        };
    </script>
    <script src="http://roundi_tracker.test/tracker.js" async></script>
</body>

</html>
