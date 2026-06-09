@extends('app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-slate-50 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-[32px] shadow-xl border border-slate-100">
        <div class="text-center mb-8">
            <div class="bg-emerald-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
            </div>
            <h2 class="text-3xl font-black text-slate-800">Selamat Datang!</h2>
            <p class="text-slate-500 text-sm mt-2">Ayo Login dulu biar kamu bisa ngasih rating dan ulasan wisata.</p>
        </div>

        <form action="/login" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Alamat Email</label>
                <input type="email" name="email" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="nama@email.com" required>
            </div>

            <div>
                <label class="block text-slate-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-3 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition" placeholder="••••••••" required>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span class="text-slate-600 font-medium">Ingat Saya</span>
                </label>
                <a href="#" class="text-emerald-600 font-bold hover:underline">Lupa Password?</a>
            </div>

            <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-4 rounded-2xl transition shadow-xl shadow-slate-200 mt-4">
                Masuk Sekarang
            </button>
        </form>

        <p class="text-center text-slate-500 text-sm mt-8 font-medium">
            Belum punya akun? 
            <a href="/register" class="text-emerald-600 font-bold hover:underline">Daftar di sini!</a>
        </p>
    </div>
</div>
@endsection