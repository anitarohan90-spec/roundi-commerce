<x-filament-widgets::widget>
    <x-filament::section>
        <div id="map" style="height: 500px; border-radius: 12px;"></div>

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let lat = {{ $order->driver->latitude ?? 0 }};
            let lng = {{ $order->driver->longitude ?? 0 }};

            let map = L.map('map').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            @if($order->driver && $order->driver->latitude && $order->driver->longitude)
                L.marker([{{ $order->driver->latitude }}, {{ $order->driver->longitude }}])
                    .addTo(map)
                    .bindPopup("Driver: {{ $order->driver->name }}")
                    .openPopup();
            @endif
        });
    </script>
@endpush

    </x-filament::section>
</x-filament-widgets::widget>
