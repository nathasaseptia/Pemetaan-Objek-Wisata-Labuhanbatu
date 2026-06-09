@extends('app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <div class="mb-8">
            <a href="/admin" class="text-emerald-600 font-bold text-sm flex items-center gap-2 mb-2 hover:underline transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-black text-slate-800">Tambah Destinasi Wisata</h1>
            <p class="text-slate-500">Lengkapi data objek wisata dan tentukan titik koordinat di peta.</p>
        </div>

        <div class="bg-white rounded-[40px] shadow-sm border border-slate-200 overflow-hidden flex flex-col md:flex-row">
            <div class="w-full md:w-1/3 p-8 border-r border-slate-100 overflow-y-auto max-h-[800px]">
                <form action="{{ route('wisata.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2 tracking-tight">Nama Objek Wisata</label>
                        <input type="text" name="nama_wisata" class="w-full px-4 py-3 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition" placeholder="Contoh: Air Terjun Linggahara" required>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2 tracking-tight">Kategori</label>
                        <select name="kategori" class="w-full px-4 py-3 border border-slate-200 rounded-2xl outline-none focus:border-emerald-500 transition appearance-none bg-white" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Alam">Wisata Alam</option>
                            <option value="Pantai">Wisata Pantai</option>
                            <option value="Sejarah">Wisata Sejarah</option>
                            <option value="Religi">Wisata Religi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2 tracking-tight">Deskripsi Wisata</label>
                        <textarea name="deskripsi" rows="4" class="w-full px-4 py-3 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition text-sm" placeholder="Ceritakan keindahan dan daya tarik tempat ini..." required></textarea>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-2 tracking-tight">Upload Foto (Maks 5)</label>
                        <input type="file" name="images[]" id="img-input" multiple accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
                        <p id="img-feedback" class="text-[10px] mt-2 font-bold uppercase text-slate-400">Pilih maksimal 5 foto terbaik</p>
                    </div>

                    <div>
                        <label class="block text-slate-700 text-sm font-bold mb-3 tracking-tight">Fasilitas Tersedia</label>
                        <div class="grid grid-cols-3 gap-2">
                            @php
                                $fas_list = [
                                    'parking' => ['icon' => 'fa-parking', 'label' => 'Parkir'],
                                    'restroom' => ['icon' => 'fa-restroom', 'label' => 'Toilet'],
                                    'mosque' => ['icon' => 'fa-mosque', 'label' => 'Musholla'],
                                    'camera' => ['icon' => 'fa-camera', 'label' => 'Foto'],
                                    'wifi' => ['icon' => 'fa-wifi', 'label' => 'WiFi'],
                                    'store' => ['icon' => 'fa-store', 'label' => 'Warung']
                                ];
                            @endphp
                            @foreach($fas_list as $key => $val)
                            <label class="flex flex-col items-center justify-center p-3 border-2 border-slate-50 rounded-2xl cursor-pointer transition hover:bg-slate-50 group has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                                <input type="checkbox" name="fasilitas[]" value="{{ $key }}" class="hidden">
                                <i class="fas {{ $val['icon'] }} text-slate-400 group-has-[:checked]:text-emerald-600 mb-1"></i>
                                <span class="text-[9px] font-bold text-slate-500 group-has-[:checked]:text-emerald-700 uppercase tracking-tighter">{{ $val['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-emerald-50 p-5 rounded-3xl border border-emerald-100">
                        <p class="text-[10px] font-black uppercase text-emerald-800 mb-3 tracking-widest">Titik Koordinat GPS</p>
                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-emerald-600 mb-1">Latitude</label>
                                <input type="text" id="lat" name="latitude" placeholder="0.0000" class="w-full px-3 py-2 bg-white border border-emerald-200 rounded-xl text-xs font-mono outline-none focus:ring-2 focus:ring-emerald-500" required>
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] font-bold text-emerald-600 mb-1">Longitude</label>
                                <input type="text" id="lng" name="longitude" placeholder="0.0000" class="w-full px-3 py-2 bg-white border border-emerald-200 rounded-xl text-xs font-mono outline-none focus:ring-2 focus:ring-emerald-500" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-2xl hover:bg-black transition shadow-xl shadow-slate-200 flex justify-center items-center gap-2">
                        <i class="fas fa-save text-sm"></i>
                        <span>Simpan Destinasi</span>
                    </button>
                </form>
            </div>

            <div class="w-full md:w-2/3 p-4 bg-slate-50 relative">
                <div id="map-input" class="h-[600px] md:h-full w-full rounded-[30px] border-4 border-white shadow-inner z-0"></div>
                <div class="absolute top-8 right-8 z-[500] bg-white/90 backdrop-blur px-4 py-2 rounded-full shadow-sm text-[10px] font-bold text-slate-500 uppercase tracking-widest border border-slate-200">
                    Klik pada peta untuk mengambil kordinat
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Inisialisasi Peta
    var map = L.map('map-input').setView([2.1153, 99.8201], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker;

    // 2. Klik Peta buat ambil kordinat
    map.on('click', function(e) {
        document.getElementById('lat').value = e.latlng.lat;
        document.getElementById('lng').value = e.latlng.lng;
        
        if (marker) {
            marker.setLatLng(e.latlng);
        } else {
            marker = L.marker(e.latlng, {
                draggable: true
            }).addTo(map);
            
            // Kalau marker ditarik manual
            marker.on('dragend', function (event) {
                var position = marker.getLatLng();
                document.getElementById('lat').value = position.lat;
                document.getElementById('lng').value = position.lng;
            });
        }
    });

    // 3. JS Proteksi Foto & Feedback
    document.getElementById('img-input').onchange = function() {
        const feedback = document.getElementById('img-feedback');
        
        if(this.files.length > 5) {
            alert("Terlalu banyak wak! Maksimal cuma 5 foto aja.");
            this.value = "";
            feedback.innerText = "Pilih maksimal 5 foto";
            feedback.className = "text-[10px] mt-2 font-bold uppercase text-rose-500";
        } else {
            feedback.innerText = this.files.length + " foto terpilih";
            feedback.className = "text-[10px] mt-2 font-bold uppercase text-emerald-600";
        }
    };
</script>
@endpush