<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="sticky top-0 z-50 w-full">
    @php
        $background = $background ?? \App\Models\BackgroundColor::first();
    @endphp
    @if ($background)
        <div class="min-h-screen flex flex-col" style="background-color: {{ $background->bg_color }};">
            <main class="flex-grow">
                <div class=" sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    @endif
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // SweetAlert listener for Livewire toasts
        document.addEventListener('livewire:init', () => {
            Livewire.on('toast', ({
                message,
                type = 'success'
            }) => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type,
                    z title: message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                });
            });
        });

        // SweetAlert confirmation for removing an item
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
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Livewire.on('modal-closed', () => {
                setTimeout(() => {
                    Livewire.dispatch('closeModal');
                }, 2000);
            });
        });
    </script>

    @livewireScripts
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.onError((status, message) => {
            if (status === 419) {
                console.error("⚠️ Livewire CSRF token expired.");
                // Instead of hard refresh, just reload the token
                window.location.reload();
            }
        });
    });
</script>


</body>

</html>
