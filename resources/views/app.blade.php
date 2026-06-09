<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GIS Wisata Labuhanbatu</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .leaflet-container { z-index: 0 !important; }
    </style>
    
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 overflow-x-hidden flex flex-col min-h-screen">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-[1000] border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <div class="bg-emerald-500 p-1.5 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    </svg>
                </div>
                <span class="font-bold text-xl tracking-tight text-slate-800">
                    Wisata <span class="text-emerald-600">Labuhanbatu</span>
                </span>
            </a>

            <div class="hidden md:flex gap-8 font-medium text-slate-600">
                <a href="/" class="hover:text-emerald-600 transition">Beranda</a>
                <a href="/wisata" class="hover:text-emerald-600 transition text-emerald-600">Peta</a>
                <a href="/#tentang" class="hover:text-emerald-600 transition">Tentang</a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm font-bold text-slate-700 hidden md:block">Halo, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-100 hover:bg-rose-200 text-rose-700 px-5 py-2 rounded-full font-bold transition text-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-full font-bold transition shadow-lg shadow-emerald-200">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm font-medium">© 2026 Pemetaan Objek Wisata Kabupaten Labuhanbatu</p>
            <p class="text-xs mt-2 text-slate-500 tracking-widest uppercase font-bold">Teknologi Rekayasa Perangkat Lunak</p>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>