<x-filament-panels::page>
    <div>
        {{-- @livewire(\App\Filament\Admin\Widgets\LocationMapWidget::class, ['order' => $record]) --}}
    </div>
    <div>
        <p class="mb-4">
            Live tracking for
            <strong>Driver: {{ $record->driver?->name ?? 'N/A' }}</strong>
            to
            <strong>Customer: {{ $record->customer->name }}</strong>.
            Map updates in real-time.
        </p>

        <x-filament::page>
    <div>
        {{-- @livewire(\App\Filament\Admin\Widgets\LocationMapWidget::class, ['order' => $record]) --}}
    </div>
</x-filament::page>

        <div
            id="map"
            wire:ignore
            class="w-full rounded-md"
            style="height: 65vh;">
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {
                // Extract order + location data from Blade
                const orderId = @json($record->id);
                const customerLocation = {
                    lat: @json($record->delivery_lat),
                    lng: @json($record->delivery_lng),
                };
                const driverInitialLocation = {
                    lat: @json($record->driver?->current_lat ?? $record->collectionPoint->lat),
                    lng: @json($record->driver?->current_lng ?? $record->collectionPoint->lng),
                };

                let map, driverMarker, directionsService, directionsRenderer;

                function initMap() {
                    map = new google.maps.Map(document.getElementById("map"), {
                        zoom: 14,
                        center: driverInitialLocation,
                    });

                    directionsService = new google.maps.DirectionsService();
                    directionsRenderer = new google.maps.DirectionsRenderer({
                        map: map,
                        suppressMarkers: true, // we use custom markers
                    });

                    // Customer Marker
                    new google.maps.Marker({
                        position: customerLocation,
                        map: map,
                        title: `Customer: {{ $record->customer->name }}`,
                        icon: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                    });

                    // Driver Marker
                    driverMarker = new google.maps.Marker({
                        position: driverInitialLocation,
                        map: map,
                        title: `Driver: {{ $record->driver?->name ?? 'N/A' }}`,
                        icon: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
                    });

                    // Draw initial route
                    calculateAndDisplayRoute(driverInitialLocation);
                }

                function calculateAndDisplayRoute(origin) {
                    directionsService.route({
                        origin,
                        destination: customerLocation,
                        travelMode: google.maps.TravelMode.DRIVING,
                    }, (response, status) => {
                        if (status === "OK") {
                            directionsRenderer.setDirections(response);
                        } else {
                            console.error("Directions request failed: " + status);
                        }
                    });
                }

                // Initialize the map
                initMap();

                // Listen for driver updates via Echo
                Echo.private(`order.${orderId}`)
                    .listen('DriverLocationUpdated', (event) => {
                        console.log('Driver location update received:', event);

                        if (driverMarker && event.lat && event.lng) {
                            const newPosition = new google.maps.LatLng(event.lat, event.lng);
                            driverMarker.setPosition(newPosition);
                            map.panTo(newPosition);
                        }
                    });
            });
        </script>

        // {{-- Load Google Maps API --}}
        <script
            async
            src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}">
        </script>
    @endpush
</x-filament-panels::page>
