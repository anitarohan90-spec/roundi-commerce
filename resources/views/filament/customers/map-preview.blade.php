<div>
    @if ($record && $record->latitude && $record->longitude)
        <div id="customer-map" style="height: 300px;"></div>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                let map = L.map('customer-map').setView([{{ $record->latitude }}, {{ $record->longitude }}], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                L.marker([{{ $record->latitude }}, {{ $record->longitude }}])
                    .addTo(map)
                    .bindPopup("{{ $record->name }}")
                    .openPopup();
            });
        </script>
    @else
        <p class="text-gray-500">No location available</p>
    @endif
</div>
