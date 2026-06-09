@extends('app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <a href="/admin" class="text-emerald-600 font-bold text-sm flex items-center gap-2 mb-2 hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-black text-slate-800">Edit Destinasi Wisata</h1>
            <p class="text-slate-500">Perbarui informasi kategori, fasilitas, dan lokasi titik koordinat.</p>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-slate-200 overflow-hidden flex flex-col md:flex-row">
            
            <div class="w-full md:w-1/3 p-8 border-r border-slate-100 overflow-y-auto max-h-[800px]">
                <form action="{{ route('wisata.update', $wisata->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2">Nama Objek Wisata</label>
                        <input type="text" name="nama_wisata" value="{{ $wisata->nama_wisata }}" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" required>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2">Kategori Wisata</label>
                        <select name="kategori" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition appearance-none bg-white" required>
                            <option value="Alam" {{ $wisata->kategori == 'Alam' ? 'selected' : '' }}>Wisata Alam</option>
                            <option value="Pantai" {{ $wisata->kategori == 'Pantai' ? 'selected' : '' }}>Wisata Pantai</option>
                            <option value="Sejarah" {{ $wisata->kategori == 'Sejarah' ? 'selected' : '' }}>Wisata Sejarah</option>
                            <option value="Religi" {{ $wisata->kategori == 'Religi' ? 'selected' : '' }}>Wisata Religi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="4" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" required>{{ $wisata->deskripsi }}</textarea>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                        <input type="text" name="alamat" value="{{ $wisata->alamat }}" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition">
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-3 tracking-tight">Fasilitas Tersedia</label>
                        <div class="grid grid-cols-3 gap-3">
                            @php
                                // Bongkar data JSON dari database jadi array
                                $fasilitas_db = json_decode($wisata->fasilitas ?? '[]');
                                
                                $fasilitas_list = [
                                    'parking' => ['icon' => 'fa-parking', 'label' => 'Parkir'],
                                    'restroom' => ['icon' => 'fa-restroom', 'label' => 'Toilet'],
                                    'mosque' => ['icon' => 'fa-mosque', 'label' => 'Musholla'],
                                    'store' => ['icon' => 'fa-store', 'label' => 'Warung'],
                                    'camera' => ['icon' => 'fa-camera', 'label' => 'Spot Foto'],
                                    'wifi' => ['icon' => 'fa-wifi', 'label' => 'WiFi']
                                ];
                            @endphp

                            @foreach($fasilitas_list as $key => $val)
                            <label class="relative flex flex-col items-center justify-center p-3 border-2 rounded-2xl cursor-pointer transition hover:bg-slate-50 group border-slate-100 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                                <input type="checkbox" name="fasilitas[]" value="{{ $key }}" class="hidden" {{ in_array($key, $fasilitas_db) ? 'checked' : '' }}>
                                
                                <i class="fas {{ $val['icon'] }} text-xl text-slate-400 group-has-[:checked]:text-emerald-600 mb-2"></i>
                                <span class="text-[10px] font-bold uppercase text-slate-500 group-has-[:checked]:text-emerald-700">{{ $val['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-emerald-50 p-5 rounded-3xl border border-emerald-100">
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-emerald-800 text-[10px] font-black uppercase mb-1">Latitude</label>
                                <input type="text" id="lat" name="latitude" value="{{ $wisata->latitude }}" class="w-full px-3 py-2 border border-emerald-200 rounded-xl bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                            </div>
                            <div class="flex-1">
                                <label class="block text-emerald-800 text-[10px] font-black uppercase mb-1">Longitude</label>
                                <input type="text" id="lng" name="longitude" value="{{ $wisata->longitude }}" class="w-full px-3 py-2 border border-emerald-200 rounded-xl bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-4 rounded-2xl transition shadow-xl shadow-slate-200 flex justify-center items-center gap-2">
                        <span>Update Data Wisata</span>
                    </button>
                </form>
            </div>

            <div class="w-full md:w-2/3 bg-slate-50 relative p-4">
                <div id="map-input" class="h-[600px] md:h-full w-full rounded-[30px] border-4 border-white shadow-inner z-0"></div>
                <div class="absolute top-8 right-8 z-[500] bg-white/90 backdrop-blur px-4 py-2 rounded-full shadow-sm text-[10px] font-bold text-slate-500 uppercase tracking-widest border border-slate-200">
                    Klik peta untuk pindah lokasi
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Peta otomatis fokus ke kordinat yang sudah ada
    var map = L.map('map-input').setView([{{ $wisata->latitude }}, {{ $wisata->longitude }}], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    // Langsung pasang marker di posisi data lama
    var marker = L.marker([{{ $wisata->latitude }}, {{ $wisata->longitude }}]).addTo(map);

    function setPin(lat, lng) {
        if (marker) { marker.setLatLng([lat, lng]); } 
        else { marker = L.marker([lat, lng]).addTo(map); }
    }

    map.on('click', function(e) {
        document.getElementById('lat').value = e.latlng.lat;
        document.getElementById('lng').value = e.latlng.lng;
        setPin(e.latlng.lat, e.latlng.lng);
    });

    function updateMapFromInput() {
        var lat = parseFloat(document.getElementById('lat').value);
        var lng = parseFloat(document.getElementById('lng').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            setPin(lat, lng);
            map.setView([lat, lng], 14);
        }
    }

    document.getElementById('lat').addEventListener('input', updateMapFromInput);
    document.getElementById('lng').addEventListener('input', updateMapFromInput);
</script>
@endpush