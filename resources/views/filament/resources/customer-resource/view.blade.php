<x-filament-panels::page>
    <h2 class="text-xl font-bold mb-4">Customer Location</h2>
    <div id="customer-view-map" style="height: 350px; border-radius: 8px;"></div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            let lat = @json($record->latitude ?? -1.2921);
            let lng = @json($record->longitude ?? 36.8219);
            let address = @json($record->address);

            let map = L.map('customer-view-map').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker([lat, lng]).addTo(map).bindPopup(address).openPopup();
        });
    </script>
</x-filament-panels::page>
