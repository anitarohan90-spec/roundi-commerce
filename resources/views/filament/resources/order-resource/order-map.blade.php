<div>
    <!-- resources/views/filament/order-map.blade.php -->

    <div id="map" class="w-full h-64 rounded-lg shadow-md"></div>

    <!-- Load the Google Maps API script -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&callback=initMap"
        async defer></script>

    <script>
        function initMap() {
            // Get the record's coordinates from Livewire/Filament
            const lat = {{ $getRecord()->delivery_current_lat }};
            const lng = {{ $getRecord()->delivery_current_lng }};
            const location = {
                lat: lat,
                lng: lng
            };

            // Create the map, centered on the delivery location
            const map = new google.maps.Map(document.getElementById('map'), {
                zoom: 15, // A good zoom level for addresses
                center: location,
            });

            // Create a marker at the delivery location
            new google.maps.Marker({
                position: location,
                map: map,
            });
        }
    </script>
</div>
