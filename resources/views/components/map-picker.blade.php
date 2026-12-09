@props(['targetId' => 'alamat-input', 'kotaId' => 'kota-input'])

<div class="space-y-2">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <span class="text-xs font-semibold text-gray-600">Pilih Titik Alamat di Peta (Opsional)</span>
        <button type="button" id="btn-gps-{{ $targetId }}" class="px-3 py-1 rounded-full bg-[#E8EFEA] hover:bg-[#D5E4DA] text-[#0F3325] text-xs font-semibold transition cursor-pointer">
            Gunakan Lokasi Saya
        </button>
    </div>
    <div id="map-{{ $targetId }}" class="w-full h-56 rounded-2xl border border-[#E2DDD0] z-10 overflow-hidden"></div>
    <p class="text-[11px] text-gray-500">Klik pada peta untuk mengisi alamat pengiriman secara otomatis.</p>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('map-{{ $targetId }}');
    if (!mapEl || typeof L === 'undefined') return;

    const defaultLat = -5.147665;
    const defaultLng = 119.432732;
    const map = L.map(mapEl).setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng]).addTo(map);

    async function fillAddress(lat, lng) {
        const alamatInput = document.getElementById('{{ $targetId }}');
        const kotaInput = document.getElementById('{{ $kotaId }}');
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`);
            const data = await res.json();
            if (data && data.display_name && alamatInput) {
                alamatInput.value = data.display_name;
            }
            if (data && data.address && kotaInput) {
                const city = data.address.city || data.address.town || data.address.county || '';
                if (city) {
                    kotaInput.value = city;
                    kotaInput.dispatchEvent(new Event('input', { bubbles: true }));
                    kotaInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        } catch (e) {
            if (alamatInput) {
                alamatInput.value = `Koordinat: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            }
        }
    }

    map.on('click', function (e) {
        const { lat, lng } = e.latlng;
        marker.setLatLng([lat, lng]);
        fillAddress(lat, lng);
    });

    const gpsBtn = document.getElementById('btn-gps-{{ $targetId }}');
    if (gpsBtn && navigator.geolocation) {
        gpsBtn.addEventListener('click', function () {
            navigator.geolocation.getCurrentPosition(function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                map.setView([lat, lng], 16);
                marker.setLatLng([lat, lng]);
                fillAddress(lat, lng);
            });
        });
    }
});
</script>
