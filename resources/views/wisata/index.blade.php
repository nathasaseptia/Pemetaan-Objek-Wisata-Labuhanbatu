@extends('app')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
<style>
    .h-custom { height: calc(100vh - 64px); }
    
    /* Styling Popup Card Premium - Tetap Sesuai UI Sebelumnya */
    .leaflet-popup-content-wrapper { padding: 0 !important; overflow: hidden; border-radius: 16px; border: none; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
    .leaflet-popup-content { margin: 0 !important; width: 260px !important; }
    .leaflet-popup-close-button { color: #334155 !important; background: white !important; border-radius: 50% !important; top: 8px !important; right: 8px !important; width: 24px !important; height: 24px !important; display: flex !important; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1); font-weight: bold; }
    .leaflet-popup-tip-container { display: none; }
    
    .custom-marker-wrapper { background: transparent; border: none; }
    .marker-pin { transition: all 0.3s ease; }
    .marker-pin:hover { transform: scale(1.1); }

    .leaflet-routing-container { 
        background-color: white; 
        border-radius: 16px; 
        padding: 10px; 
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); 
        border: 1px solid #f1f5f9;
        max-height: 300px;
        overflow-y: auto;
        font-size: 11px;
    }
</style>
@endpush

@section('content')
<div class="relative w-full h-custom bg-slate-100">
    <div id="map-explore" class="absolute inset-0 z-0"></div>

    <div class="absolute top-6 left-6 z-[1000] w-80 flex flex-col gap-4 pointer-events-none">
        <div class="bg-white p-2 rounded-2xl shadow-lg border border-slate-100 flex items-center gap-3 pointer-events-auto">
            <svg class="w-5 h-5 text-slate-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" id="input-pencarian" placeholder="Cari wisata di peta..." class="w-full bg-transparent outline-none text-sm py-2 text-slate-700">
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden pointer-events-auto py-2">
            <a href="#" class="btn-kategori flex items-center justify-between px-5 py-3 hover:bg-slate-50 transition" data-kategori="semua">
                <div class="flex items-center gap-3">
                    <div class="text-emerald-600"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg></div>
                    <span class="text-sm font-bold text-emerald-700">Semua Kategori</span>
                </div>
            </a>
            <a href="#" class="btn-kategori flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition" data-kategori="alam">
                <div class="w-3 h-3 rounded-full bg-emerald-500"></div><span class="text-sm font-medium text-slate-700">Wisata Alam</span>
            </a>
            <a href="#" class="btn-kategori flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition" data-kategori="pantai">
                <div class="w-3 h-3 rounded-full bg-blue-500"></div><span class="text-sm font-medium text-slate-700">Wisata Pantai</span>
            </a>
            <a href="#" class="btn-kategori flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition" data-kategori="sejarah">
                <div class="w-3 h-3 rounded-full bg-orange-500"></div><span class="text-sm font-medium text-slate-700">Wisata Sejarah</span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    var map = L.map('map-explore', { zoomControl: false }).setView([2.1153, 99.8201], 10);
    L.control.zoom({ position: 'bottomright' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    var semuaWisata = @json($wisatas);
    var markerLayer = L.layerGroup().addTo(map);
    var routingControl = null;
    var userMarker = null;

    function tampilkanMarker(dataYangDifilter) {
        markerLayer.clearLayers();

        dataYangDifilter.forEach(function(tempat, index) {
            if (tempat.latitude && tempat.longitude) {
                
                // --- LOGIKA PERBAIKAN FOTO (START) ---
                let fotoArray = [];
                try {
                    // Cek apakah data images ada dan merupakan string JSON
                    fotoArray = JSON.parse(tempat.images || '[]');
                } catch (e) {
                    fotoArray = [];
                }

                // Tentukan URL Foto: Ambil foto pertama, kalau tidak ada pakai placeholder
                let fotoURL = fotoArray.length > 0 
                    ? `/uploads/wisata/${fotoArray[0]}` 
                    : `https://via.placeholder.com/400x200?text=No+Image`;
                // --- LOGIKA PERBAIKAN FOTO (END) ---

                var customIcon = L.divIcon({
                    className: 'custom-marker-wrapper',
                    html: `<div class="marker-pin w-8 h-8 bg-emerald-600 rounded-full border-4 border-white shadow-lg flex items-center justify-center text-white font-bold text-[11px]">${index + 1}</div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 16],
                    popupAnchor: [0, -16]
                });

                var popupHTML = `
                    <div class="bg-white w-full">
                        <img src="${fotoURL}" class="w-full h-32 object-cover" onerror="this.src='https://via.placeholder.com/400x200?text=Foto+Gagal+Dimuat'">
                        <div class="p-4">
                            <h3 class="font-black text-slate-800 text-base leading-tight">${tempat.nama_wisata}</h3>
                            <p class="text-[11px] text-slate-400 mb-3 mt-1">${tempat.alamat || 'Labuhanbatu'}</p>
                            
                            <div class="flex flex-col gap-2">
                                <a href="/wisata/${tempat.id}/detail" class="flex justify-center items-center w-full bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-lg text-xs font-bold transition">
                                    Lihat Detail
                                </a>
                                <button onclick="buatRuteLangsung(${tempat.latitude}, ${tempat.longitude})" class="flex justify-center items-center w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg text-xs font-bold transition shadow-md shadow-emerald-200">
                                    <i class="fas fa-directions mr-2"></i> Rute dari Lokasiku
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                var marker = L.marker([parseFloat(tempat.latitude), parseFloat(tempat.longitude)], {icon: customIcon})
                              .bindPopup(popupHTML);
                markerLayer.addLayer(marker);
            }
        });
    }

    tampilkanMarker(semuaWisata);

    // Search & Filter Logic Tetap Sesuai Permintaan (Tidak Diubah UI-nya)
    document.getElementById('input-pencarian').addEventListener('input', function(e) {
        var val = e.target.value.toLowerCase();
        var filter = semuaWisata.filter(t => (t.nama_wisata && t.nama_wisata.toLowerCase().includes(val)));
        tampilkanMarker(filter);
    });

    document.querySelectorAll('.btn-kategori').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var kat = this.getAttribute('data-kategori').toLowerCase();
            if (kat === 'semua') {
                tampilkanMarker(semuaWisata);
            } else {
                var filter = semuaWisata.filter(t => t.kategori && t.kategori.toLowerCase() === kat);
                tampilkanMarker(filter);
            }
        });
    });

    function buatRuteLangsung(dLat, dLng) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(pos => {
                if (routingControl) map.removeControl(routingControl);
                if (userMarker) map.removeLayer(userMarker);
                userMarker = L.marker([pos.coords.latitude, pos.coords.longitude]).addTo(map).bindPopup('Lokasi Kamu').openPopup();
                routingControl = L.Routing.control({
                    waypoints: [ L.latLng(pos.coords.latitude, pos.coords.longitude), L.latLng(dLat, dLng) ],
                    lineOptions: { styles: [{color: '#059669', opacity: 0.8, weight: 6}] },
                    createMarker: function() { return null; }
                }).addTo(map);
                map.closePopup();
            });
        }
    }
</script>
@endpush