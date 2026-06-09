@extends('app')

@section('content')
<div class="flex min-h-screen bg-slate-50">
    <div class="w-64 bg-slate-900 text-slate-400 p-6 flex flex-col gap-8 hidden md:flex">
        <div class="flex items-center gap-3 text-white px-2">
            <div class="bg-emerald-500 p-1.5 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <span class="font-bold tracking-wide text-lg">Panel Admin</span>
        </div>

        <nav class="flex flex-col gap-2 font-medium">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-900/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('wisata.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Tambah Wisata
            </a>
            <a href="/wisata" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                Lihat Peta
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-800 mt-4 pt-6">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-900/50 hover:text-red-400 rounded-xl transition text-left font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="flex-1 p-8 md:p-12 overflow-y-auto">
        <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-800 leading-tight">Dashboard Utama</h1>
                <p class="text-slate-500">Selamat datang kembali, <span class="text-emerald-600 font-bold">{{ Auth::user()?->name ?? 'Admin' }}</span>.</p>
            </div>
            <a href="{{ route('wisata.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3.5 rounded-2xl font-bold transition shadow-xl shadow-emerald-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Destinasi Baru
            </a>
        </header>

        @if(session('success'))
        <div class="mb-8 bg-emerald-100 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 animate-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm flex flex-col gap-1">
                <div class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Destinasi</div>
                <div class="text-5xl font-black text-slate-800">{{ $wisatas->count() }}</div>
            </div>
            <div class="bg-emerald-600 p-8 rounded-[32px] shadow-xl shadow-emerald-100 flex flex-col gap-1 text-white">
                <div class="text-emerald-100 text-xs font-bold uppercase tracking-widest">Status Sistem</div>
                <div class="text-3xl font-black italic">Online & Aktif</div>
            </div>
        </div>

        <div class="bg-white rounded-[40px] border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-100 bg-white">
                <h3 class="font-black text-slate-800 text-xl tracking-tight">Manajemen Lokasi Wisata</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-widest">
                            <th class="p-6 font-bold">Nama Objek Wisata</th>
                            <th class="p-6 font-bold">Alamat / Desa</th>
                            <th class="p-6 font-bold text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($wisatas as $w)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-6">
                                <div class="font-bold text-slate-800 text-base">{{ $w->nama_wisata }}</div>
                                <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold uppercase tracking-tighter">{{ $w->kategori ?? 'Umum' }}</span>
                            </td>
                            <td class="p-6 text-slate-500 font-medium">{{ $w->alamat ?? 'Labuhanbatu' }}</td>
                            <td class="p-6">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('wisata.edit', $w->id) }}" class="bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('wisata.destroy', $w->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data {{ $w->nama_wisata }} ini wak? Datanya bakal ilang permanen lho!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="bg-slate-100 p-4 rounded-full text-slate-400">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H4a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <p class="text-slate-500 font-medium">Belum ada data wisata nih wak. Ayo gas tambah dulu!</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection