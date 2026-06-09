import { Head, Link } from '@inertiajs/react';
import { MapContainer, TileLayer } from 'react-leaflet';
import 'leaflet/dist/leaflet.css';

export default function Welcome({ auth }) {
    // Koordinat Rantauprapat / Labuhanbatu
    const labuhanbatuPosition = [2.1153, 99.8201];

    return (
        <div className="bg-white min-h-screen font-sans">
            <Head title="Pesona Wisata Labuhanbatu" />

            {/* ================= HERO SECTION (SEPERTI DI GAMBAR) ================= */}
            <div className="relative w-full h-screen">
                {/* Background Image */}
                <div 
                    className="absolute inset-0 bg-cover bg-center"
                    style={{ backgroundImage: "url('https://images.unsplash.com/photo-1518182170546-0766de6b6aa9?q=80&w=2070&auto=format&fit=crop')" }}
                ></div>
                
                {/* Gradient Overlay (Agar teks warna putih bisa terbaca) */}
                <div className="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

                {/* Navbar */}
                <nav className="absolute top-0 w-full px-8 py-6 flex justify-between items-center z-50 text-white">
                    <div className="flex items-center gap-2">
                        {/* Ikon Logo */}
                        <svg className="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                        <span className="text-xl font-bold tracking-widest">GIS LABURA</span>
                    </div>
                    
                    <div className="hidden md:flex gap-8 text-sm font-medium">
                        <a href="#" className="hover:text-blue-300 transition">Beranda</a>
                        <a href="#destinasi" className="hover:text-blue-300 transition">Destinasi</a>
                        <a href="#peta" className="hover:text-blue-300 transition">Peta Interaktif</a>
                        <a href="#tentang" className="hover:text-blue-300 transition">Tentang Kami</a>
                    </div>

                    <div className="flex gap-4">
                        {auth?.user ? (
                            <Link href="/dashboard" className="px-5 py-2 bg-white/20 backdrop-blur-md rounded-lg hover:bg-white/30 transition">Dashboard</Link>
                        ) : (
                            <>
                                <Link href="/login" className="px-5 py-2 bg-black/40 backdrop-blur-md rounded-lg hover:bg-black/60 transition">Login</Link>
                                <Link href="/register" className="px-5 py-2 bg-white text-black font-semibold rounded-lg hover:bg-gray-200 transition">Sign Up</Link>
                            </>
                        )}
                    </div>
                </nav>

                {/* Konten Hero (Kiri) */}
                <div className="absolute top-1/2 -translate-y-1/2 left-8 md:left-16 max-w-2xl text-white z-10">
                    <div className="flex items-center gap-2 mb-4">
                        <svg className="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span className="text-lg font-medium tracking-wide">Labuhanbatu, Sumatera Utara</span>
                    </div>
                    
                    <h1 className="text-6xl md:text-8xl font-black mb-6 leading-none tracking-tight">
                        PESONA <br /> WISATA
                    </h1>
                    
                    <p className="text-gray-200 text-lg mb-8 max-w-lg leading-relaxed">
                        Jelajahi keindahan alam tersembunyi di Kabupaten Labuhanbatu. Dari gemuruh air terjun hingga ketenangan pulau-pulau kecil di aliran sungai.
                    </p>
                    
                    <div className="flex gap-4">
                        <a href="#peta" className="px-8 py-3 bg-white text-black font-bold rounded-full hover:bg-gray-200 transition shadow-lg">
                            Jelajahi Sekarang
                        </a>
                        <button className="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center hover:bg-white/30 transition">
                            <svg className="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                        </button>
                    </div>
                </div>

                {/* Destination Cards (Kanan Bawah) */}
                <div className="hidden lg:flex absolute bottom-8 right-8 gap-4 z-10">
                    <div className="w-48 h-64 rounded-2xl overflow-hidden relative group cursor-pointer border-2 border-white/20">
                        <img src="https://images.unsplash.com/photo-1432405972618-fc24cfd20022?q=80&w=1000&auto=format&fit=crop" alt="Linggahara" className="w-full h-full object-cover group-hover:scale-110 transition duration-500" />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-4">
                            <span className="text-xs text-blue-300 font-semibold">Rantau Selatan</span>
                            <span className="text-white font-bold text-lg leading-tight">Air Terjun Linggahara</span>
                        </div>
                    </div>
                    
                    <div className="w-48 h-64 rounded-2xl overflow-hidden relative group cursor-pointer border-2 border-white/20">
                        <img src="https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?q=80&w=1000&auto=format&fit=crop" alt="Puncak Hoza" className="w-full h-full object-cover group-hover:scale-110 transition duration-500" />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-4">
                            <span className="text-xs text-green-300 font-semibold">Bilah Barat</span>
                            <span className="text-white font-bold text-lg leading-tight">Wisata Puncak Hoza</span>
                        </div>
                    </div>

                    <div className="w-48 h-64 rounded-2xl overflow-hidden relative group cursor-pointer border-2 border-white/20">
                        <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1000&auto=format&fit=crop" alt="Pulau Sikantan" className="w-full h-full object-cover group-hover:scale-110 transition duration-500" />
                        <div className="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex flex-col justify-end p-4">
                            <span className="text-xs text-yellow-300 font-semibold">Bilah Hilir</span>
                            <span className="text-white font-bold text-lg leading-tight">Pulau Sikantan</span>
                        </div>
                    </div>
                </div>
            </div>

            {/* ================= TENTANG RANTAUPRAPAT ================= */}
            <section id="tentang" className="py-24 px-8 max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-16">
                <div className="w-full md:w-1/2">
                    <h3 className="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2">Ibu Kota Labuhanbatu</h3>
                    <h2 className="text-4xl font-black text-gray-900 mb-6">Mengenal Lebih Dekat Kota Rantauprapat</h2>
                    <p className="text-gray-600 mb-4 leading-relaxed text-lg">
                        Rantauprapat bukan sekadar pusat pemerintahan Kabupaten Labuhanbatu, tetapi juga merupakan urat nadi pergerakan ekonomi di kawasan Pantai Timur Sumatera Utara. 
                    </p>
                    <p className="text-gray-600 mb-8 leading-relaxed">
                        Kota ini diapit oleh perkebunan kelapa sawit dan karet yang luas, serta dilewati oleh aliran Sungai Bilah yang bersejarah. Kemajuan infrastruktur dan keberagaman budaya menjadikan Rantauprapat titik kumpul yang strategis bagi wisatawan sebelum menjelajahi pesona alam Labuhanbatu lainnya.
                    </p>
                    <div className="flex gap-8 border-t border-gray-200 pt-8">
                        <div>
                            <h4 className="text-3xl font-black text-gray-900">9</h4>
                            <span className="text-sm text-gray-500 font-medium">Kecamatan</span>
                        </div>
                        <div>
                            <h4 className="text-3xl font-black text-gray-900">98+</h4>
                            <span className="text-sm text-gray-500 font-medium">Desa/Kelurahan</span>
                        </div>
                        <div>
                            <h4 className="text-3xl font-black text-gray-900">20+</h4>
                            <span className="text-sm text-gray-500 font-medium">Titik Wisata</span>
                        </div>
                    </div>
                </div>
                <div className="w-full md:w-1/2 relative">
                    <div className="absolute inset-0 bg-blue-600 rounded-2xl transform translate-x-4 translate-y-4 -z-10"></div>
                    <img 
                        src="https://images.unsplash.com/photo-1596404981143-6902d28f8047?q=80&w=1000&auto=format&fit=crop" 
                        alt="Kota Rantauprapat" 
                        className="rounded-2xl shadow-xl w-full h-[400px] object-cover"
                    />
                </div>
            </section>

            {/* ================= PETA INTERAKTIF SECTION ================= */}
            <section id="peta" className="bg-gray-50 py-24">
                <div className="max-w-7xl mx-auto px-8 mb-12 text-center">
                    <h2 className="text-4xl font-black text-gray-900 mb-4">Peta Persebaran Wisata</h2>
                    <p className="text-gray-600 max-w-2xl mx-auto">
                        Gunakan peta interaktif di bawah ini untuk mencari dan melihat secara langsung lokasi titik wisata yang tersebar di seluruh penjuru Kabupaten Labuhanbatu.
                    </p>
                </div>
                
                {/* Wadah Peta */}
                <div className="max-w-6xl mx-auto px-8">
                    <div className="rounded-2xl overflow-hidden shadow-2xl border-4 border-white h-[600px] w-full z-0 relative">
                        <MapContainer 
                            center={labuhanbatuPosition} 
                            zoom={10} 
                            style={{ height: '100%', width: '100%', zIndex: 0 }}
                        >
                            <TileLayer
                                url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                                attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                            />
                        </MapContainer>
                    </div>
                </div>
            </section>
            
            {/* ================= FOOTER ================= */}
            <footer className="bg-gray-900 text-white py-12 text-center">
                <p className="text-gray-400">© 2026 Sistem Informasi Geografis Pariwisata Labuhanbatu.</p>
            </footer>
        </div>
    );
}