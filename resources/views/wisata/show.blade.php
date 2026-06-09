@extends('app')

@push('styles')
{{-- Link CSS Swiper.js --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
<style>
    .leaflet-routing-container { background-color: white; border-radius: 12px; padding: 10px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); font-size: 11px; }
    
    /* Custom Style Swiper */
    .swiper { width: 100%; height: 450px; border-radius: 40px; border: 4px solid white; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .swiper-slide img { width: 100%; height: 100%; object-cover: cover; }
    .swiper-button-next, .swiper-button-prev { color: #10b981 !important; background: white; width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .swiper-button-next:after, .swiper-button-prev:after { font-size: 18px !important; font-weight: bold; }
    .swiper-pagination-bullet-active { background: #10b981 !important; }
</style>
@endpush

@section('content')
<div class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-6xl mx-auto">
        <a href="/wisata" class="inline-flex items-center gap-2 text-slate-500 mb-6 font-bold hover:text-emerald-600 transition">
            <i class="fas fa-arrow-left"></i> Kembali ke Peta
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                
                <div class="relative">
                    @php $imgs = json_decode($wisata->images ?? '[]'); @endphp
                    
                    @if(count($imgs) > 0)
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                @foreach($imgs as $i)
                                <div class="swiper-slide">
                                    <img src="{{ asset('uploads/wisata/' . $i) }}" alt="{{ $wisata->nama_wisata }}">
                                </div>
                                @endforeach
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    @else
                        <div class="w-full h-[300px] bg-slate-200 rounded-[40px] flex items-center justify-center text-slate-400 border-2 border-dashed border-slate-300">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <p class="font-bold uppercase text-xs tracking-widest">Foto tidak tersedia</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100">
                    <h1 class="text-4xl font-black text-slate-800 mb-2">{{ $wisata->nama_wisata }}</h1>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">{{ $wisata->kategori }}</span>
                        <span class="text-slate-400 text-sm italic"><i class="fas fa-map-marker-alt"></i> {{ $wisata->alamat ?? 'Labuhanbatu' }}</span>
                    </div>
                    <h3 class="font-black text-slate-800 text-lg mb-2">Deskripsi</h3>
                    <p class="text-slate-600 leading-relaxed text-justify">{{ $wisata->deskripsi }}</p>
                </div>

                <div class="bg-white p-8 rounded-[40px] shadow-sm border border-slate-100">
                    <h3 class="font-black text-slate-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-concierge-bell text-emerald-600"></i> Fasilitas Tersedia
                    </h3>
                    <div class="flex flex-wrap gap-4">
                        @php 
                            $fas = json_decode($wisata->fasilitas ?? '[]'); 
                            $icons = [
                                'parking' => ['icon' => 'fa-parking', 'label' => 'Parkir'],
                                'restroom' => ['icon' => 'fa-restroom', 'label' => 'Toilet'],
                                'mosque' => ['icon' => 'fa-mosque', 'label' => 'Musholla'],
                                'camera' => ['icon' => 'fa-camera', 'label' => 'Foto'],
                                'wifi' => ['icon' => 'fa-wifi', 'label' => 'WiFi'],
                                'store' => ['icon' => 'fa-store', 'label' => 'Warung']
                            ];
                        @endphp
                        @forelse($fas as $f)
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex flex-col items-center gap-1 w-24 transition hover:bg-emerald-50 hover:border-emerald-200 group">
                                <i class="fas {{ $icons[$f]['icon'] ?? 'fa-check' }} text-slate-400 group-hover:text-emerald-600 text-xl"></i>
                                <span class="text-[10px] font-bold text-slate-500 group-hover:text-emerald-700 uppercase">{{ $icons[$f]['label'] ?? $f }}</span>
                            </div>
                        @empty
                            <p class="text-slate-400 italic text-sm">Fasilitas belum diisi admin.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100">
                    <h4 class="font-black text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-route text-emerald-600"></i> Lokasi & Rute
                    </h4>
                    <div id="map-detail" class="h-64 w-full rounded-2xl mb-4 border-2 border-slate-50 z-0"></div>
                    <button onclick="buatRuteDetail()" class="w-full bg-emerald-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-emerald-100 transition hover:bg-emerald-700 flex items-center justify-center gap-2">
                        <i class="fas fa-location-arrow"></i> Navigasi dari Lokasiku
                    </button>
                </div>

                <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100">
                    <h4 class="font-black text-slate-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-star text-amber-400"></i> Ulasan Pengunjung
                    </h4>
                    <div class="flex items-center gap-4 mb-8 bg-slate-50 p-4 rounded-2xl">
                        <span class="text-5xl font-black text-slate-800">{{ number_format($avgRating, 1) }}</span>
                        <div class="text-amber-400">
                            <div class="flex mb-1">
                                @for($i=1; $i<=5; $i++)
                                    <i class="{{ $i <= round($avgRating) ? 'fas' : 'far' }} fa-star text-sm"></i>
                                @endfor
                            </div>
                            <span class="text-slate-400 text-xs font-bold uppercase tracking-tighter">{{ count($ulasans) }} Ulasan</span>
                        </div>
                    </div>

                    @auth
                    <form action="{{ route('ulasan.store', $wisata->id) }}" method="POST" class="space-y-4 border-t border-slate-100 pt-6 mb-6">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Beri Rating (1-5)</label>
                            <input type="number" name="rating" min="1" max="5" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-emerald-500 font-bold" value="5" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Komentar</label>
                            <textarea name="komentar" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-emerald-500" placeholder="Apa pendapat kau wak tentang tempat ini?" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-slate-900 text-white font-bold py-3.5 rounded-xl hover:bg-black transition shadow-lg">Kirim Ulasan</button>
                    </form>
                    @else
                        <div class="text-center p-4 bg-amber-50 rounded-2xl border border-amber-100 mb-6">
                            <p class="text-xs text-amber-700 font-medium">Mau ngasih ulasan? Login dulu ya wak!</p>
                        </div>
                    @endauth

                    <div class="space-y-4 max-h-96 overflow-y-auto pr-2 custom-scrollbar">
                        @forelse($ulasans as $u)
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 transition hover:border-emerald-200">
                            <div class="flex justify-between items-center mb-2">
                                <p class="font-bold text-sm text-slate-800">{{ $u->user->name }}</p>
                                <span class="bg-white px-2 py-1 rounded-lg text-amber-500 text-[10px] font-black border border-slate-100">
                                    <i class="fas fa-star"></i> {{ $u->rating }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 italic leading-relaxed">"{{ $u->komentar }}"</p>
                            <p class="text-[9px] text-slate-400 mt-2 font-bold uppercase">{{ $u->created_at->diffForHumans() }}</p>
                        </div>
                        @empty
                        <p class="text-center text-slate-400 text-xs py-10 italic border-2 border-dashed border-slate-100 rounded-2xl">Belum ada ulasan. Jadi yang pertama wak!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Link JS Swiper.js --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    // 1. Inisialisasi Swiper (Slider)
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });

    // 2. Inisialisasi Peta
    var lat = {{ $wisata->latitude }}, lng = {{ $wisata->longitude }};
    var mapDetail = L.map('map-detail').setView([lat, lng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(mapDetail);
    
    L.marker([lat, lng]).addTo(mapDetail).bindPopup('<b class="text-emerald-600">{{ $wisata->nama_wisata }}</b>').openPopup();

    // 3. Fungsi Rute
    function buatRuteDetail() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                L.Routing.control({
                    waypoints: [
                        L.latLng(pos.coords.latitude, pos.coords.longitude),
                        L.latLng(lat, lng)
                    ],
                    lineOptions: { styles: [{color: '#10b981', opacity: 0.8, weight: 6}] },
                    createMarker: function() { return null; }
                }).addTo(mapDetail);
            }, function() {
                alert("Gagal ambil lokasi wak, pastikan GPS aktif!");
            });
        }
    }
</script>
@endpush