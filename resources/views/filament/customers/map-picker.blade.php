<div>
    <div id="customer-map-picker" style="height: 350px; border-radius: 8px; overflow: hidden;"></div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            let latInput = document.querySelector("input[name='latitude']");
            let lngInput = document.querySelector("input[name='longitude']");
            let addressSelect = document.querySelector("select[name='address']");

            let lat = parseFloat(latInput?.value) || -1.2921;  // Default Nairobi
            let lng = parseFloat(lngInput?.value) || 36.8219;

            let map = L.map('customer-map-picker').setView([lat, lng], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            // Update form when marker is dragged
            marker.on("dragend", async (e) => {
                let position = marker.getLatLng();
                let newLat = position.lat;
                let newLng = position.lng;

                latInput.value = newLat;
                lngInput.value = newLng;

                let url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${newLat}&lon=${newLng}`;
                let response = await fetch(url);
                let data = await response.json();

                if (data && data.display_name) {
                    let option = new Option(data.display_name, data.display_name, true, true);
                    addressSelect.appendChild(option);
                    addressSelect.value = data.display_name;
                    addressSelect.dispatchEvent(new Event('change'));
                }
            });

            // Move marker when address is changed
            addressSelect?.addEventListener("change", async () => {
                if (!addressSelect.value) return;
                let url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(addressSelect.value)}`;
                let response = await fetch(url);
                let data = await response.json();

                if (data.length > 0) {
                    let newLat = parseFloat(data[0].lat);
                    let newLng = parseFloat(data[0].lon);

                    latInput.value = newLat;
                    lngInput.value = newLng;

                    marker.setLatLng([newLat, newLng]);
                    map.setView([newLat, newLng], 14);
                }
            });
        });
    </script>
</div>
