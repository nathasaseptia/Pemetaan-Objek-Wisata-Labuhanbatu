@extends('app')

@section('content')
<div class="relative bg-slate-900 h-[650px] flex items-center overflow-hidden">
    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070" class="absolute inset-0 w-full h-full object-cover opacity-50">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/40 to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 w-full text-white">
        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
            Pemetaan Objek Wisata <br>
            <span class="text-emerald-400 font-black">Labuhanbatu</span>
        </h1>
        <p class="text-xl text-slate-300 max-w-2xl mb-10 leading-relaxed font-medium">
            Sistem Informasi Geografis Berbasis Web. Temukan berbagai destinasi wisata terbaik di Labuhanbatu dengan peta interaktif.
        </p>
        
        <form action="/wisata" method="GET" class="bg-white p-2 rounded-2xl flex max-w-xl shadow-2xl mb-16 border border-white/20 text-slate-900">
            <input type="text" name="search" placeholder="Cari tempat wisata (contoh: Linggahara)..." class="flex-1 px-6 py-3 outline-none rounded-l-xl font-medium">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 transition px-6 py-3 rounded-xl text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </form>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl">
            <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10">
                <div class="text-3xl font-black mb-1">{{ $wisatas->count() }}</div>
                <div class="text-slate-400 text-xs uppercase tracking-widest font-bold">Tempat Wisata</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10">
                <div class="text-3xl font-black mb-1">{{ $totalKategori }}</div>
                <div class="text-slate-400 text-xs uppercase tracking-widest font-bold">Kategori</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10">
                <div class="text-3xl font-black mb-1">{{ $totalUlasan }}</div>
                <div class="text-slate-400 text-xs uppercase tracking-widest font-bold">Ulasan</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md p-6 rounded-3xl border border-white/10">
                <div class="text-3xl font-black mb-1">{{ number_format($avgRating, 1) }}</div>
                <div class="text-slate-400 text-xs uppercase tracking-widest font-bold">Rating</div>
            </div>
        </div>
    </div>
</div>

<section id="peta" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center mb-12">
        <h2 class="text-4xl font-black text-slate-900 mb-4">Peta Persebaran Objek Wisata</h2>
        <p class="text-slate-500 max-w-2xl mx-auto text-lg">Eksplorasi lokasi wisata melalui peta interaktif kami. Pilih penanda untuk melihat detail informasi setiap lokasi.</p>
    </div>

    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-slate-100 p-4 rounded-[40px] shadow-2xl border border-slate-200 h-[650px] relative overflow-hidden">
            <div id="map-utama" class="h-full w-full rounded-[30px] z-0"></div>
        </div>
    </div>
</section>

<section id="tentang" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-64 h-64 bg-emerald-100 rounded-[60px] -z-0"></div>
                    <div class="relative bg-white p-8 rounded-[50px] shadow-xl border border-slate-100 flex flex-col items-center text-center">
                        
                        <img src="{{ asset('images/panjii.png') }}" alt="Foto Nathasa Septianingrum" class="w-40 h-40 object-cover rounded-full mb-6 border-8 border-slate-50 shadow-inner relative z-10">
                        
                        <h3 class="text-2xl font-black text-slate-800">Nathasa Septianingrum</h3>
                        <p class="text-emerald-600 font-bold mb-6">Full-stack Developer</p>
                        
                        <div class="space-y-3 w-full">
                            <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-2xl">
                                <i class="fas fa-university text-slate-400"></i>
                                <span class="text-xs font-bold text-slate-600 uppercase">Politeknik Negeri Medan</span>
                            </div>
                            <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-2xl">
                                <i class="fas fa-code text-slate-400"></i>
                                <span class="text-xs font-bold text-slate-600 uppercase">Teknologi Rekayasa Perangkat Lunak</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <h2 class="text-4xl font-black text-slate-900 mb-8 leading-tight">Membangun Solusi Digital untuk <span class="text-emerald-500">Pariwisata Daerah</span></h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-6">
                    Aplikasi ini dikembangkan sebagai <strong>Sistem Informasi Geografis (SIG)</strong> yang bertujuan untuk mendigitalisasi data persebaran objek wisata di Kabupaten Labuhanbatu. 
                </p>
                <p class="text-slate-600 text-lg leading-relaxed mb-10">
                    Dengan mengintegrasikan teknologi pemetaan berbasis web dan basis data spasial, aplikasi ini memudahkan wisatawan dalam menemukan rute terbaik dan fasilitas yang tersedia di setiap destinasi.
                </p>

                <div class="grid grid-cols-3 sm:grid-cols-5 gap-4">
                    <div class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm transition hover:shadow-md">
                        <i class="fab fa-laravel text-rose-600 text-2xl"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">Laravel</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm transition hover:shadow-md">
                        <i class="fas fa-database text-blue-600 text-2xl"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">PostGIS</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm transition hover:shadow-md">
                        <i class="fas fa-map-marked-alt text-emerald-600 text-2xl"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">Leaflet</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm transition hover:shadow-md">
                        <i class="fab fa-css3-alt text-sky-500 text-2xl"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">Tailwind</span>
                    </div>
                    <div class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm transition hover:shadow-md">
                        <i class="fas fa-route text-orange-500 text-2xl"></i>
                        <span class="text-[9px] font-black uppercase text-slate-400">OSRM</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
<style>
    .leaflet-popup-content-wrapper { border-radius: 16px; padding: 0; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
    .leaflet-popup-content { margin: 0; width: 220px !important; }
</style>
<script>
    var map = L.map('map-utama', { scrollWheelZoom: false }).setView([2.1153, 99.8201], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);

    var wisatas = @json($wisatas);
    
    wisatas.forEach(function(tempat) {
        if(tempat.latitude && tempat.longitude) {
            let fotoArray = [];
            try { fotoArray = JSON.parse(tempat.images || '[]'); } catch (e) { fotoArray = []; }
            let fotoURL = fotoArray.length > 0 ? `/uploads/wisata/${fotoArray[0]}` : `https://via.placeholder.com/400x200?text=Wisata`;

            var popupHTML = `
                <div class="w-full">
                    <div class="bg-emerald-500 px-4 py-2 text-white font-bold text-xs uppercase tracking-widest">${tempat.kategori || 'Wisata'}</div>
                    <div class="p-4">
                        <img src="${fotoURL}" class="w-full h-24 object-cover mb-3 rounded-lg" onerror="this.src='https://via.placeholder.com/400x200?text=Wisata'">
                        <h3 class="font-black text-slate-800 text-sm mb-1">${tempat.nama_wisata}</h3>
                        <p class="text-[10px] text-slate-500 line-clamp-2 mb-4 leading-relaxed">${tempat.deskripsi}</p>
                        <a href="/wisata/${tempat.id}/detail" class="block text-center w-full bg-slate-900 hover:bg-black text-white py-2.5 rounded-xl text-[10px] font-bold transition">
                            Lihat Detail Objek
                        </a>
                    </div>
                </div>
            `;
            L.marker([tempat.latitude, tempat.longitude]).addTo(map).bindPopup(popupHTML);
        }
    });
</script>
@endpush