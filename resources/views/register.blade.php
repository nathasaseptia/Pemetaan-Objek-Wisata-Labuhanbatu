@extends('app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-slate-50 px-4 py-12">
    <div class="max-w-md w-full bg-white p-8 rounded-[32px] shadow-xl border border-slate-100">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-black text-slate-800">Buat Akun Baru</h2>
            <p class="text-slate-500 text-sm mt-2">Daftar dulu biar bisa ikutan nge-rate wisata Labuhanbatu.</p>
        </div>

        <form action="/register" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="Contoh: Natsep" required>
            </div>

            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Alamat Email</label>
                <input type="email" name="email" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="nama@email.com" required>
            </div>

            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="Minimal 8 karakter" required>
            </div>

            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-2xl transition shadow-xl shadow-emerald-200 mt-6">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-slate-500 text-sm mt-8 font-medium">
            Sudah punya akun? 
            <a href="/login" class="text-slate-900 font-bold hover:underline">Langsung Login</a>
        </p>
    </div>
</div>
@endsection