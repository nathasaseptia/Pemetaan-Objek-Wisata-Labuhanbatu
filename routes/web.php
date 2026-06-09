<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\DB; // <-- WAJIB
use App\Models\Wisata;            // <-- WAJIB
use App\Models\Ulasan;

// ---------------------------------------------
// HALAMAN UTAMA (LANDING PAGE)
// ---------------------------------------------
Route::get('/', function () {
    // Ambil data wisata dengan kordinat PostGIS
    $wisatas = App\Models\Wisata::select(
        'id', 'nama_wisata', 'deskripsi', 'kategori',
        DB::raw('ST_Y(location::geometry) as latitude'),
        DB::raw('ST_X(location::geometry) as longitude')
    )->get();

    // Hitung statistik otomatis
    $totalKategori = App\Models\Wisata::distinct('kategori')->count('kategori') ?: 0;
    $totalUlasan = App\Models\Ulasan::count();
    $avgRating = App\Models\Ulasan::avg('rating') ?: 0;

    return view('welcome', compact('wisatas', 'totalKategori', 'totalUlasan', 'avgRating'));
});

// ---------------------------------------------
// FITUR PETA (Bisa diakses publik)
// ---------------------------------------------
Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/wisata/{id}/detail', [WisataController::class, 'show'])->name('wisata.show');

// ---------------------------------------------
// FITUR KHUSUS USER LOGIN
// ---------------------------------------------
Route::middleware('auth')->group(function () {
    // Kirim ulasan
    Route::post('/wisata/{id}/ulasan', [WisataController::class, 'storeUlasan'])->name('ulasan.store');

    // DASHBOARD ADMIN & CRUD (Hanya bisa dibuka kalau sudah login)
    Route::get('/admin', function () {
        $wisatas = App\Models\Wisata::all(); 
        return view('admin_dashboard', compact('wisatas'));
    })->name('admin.dashboard');

    Route::get('/wisata/create', [WisataController::class, 'create'])->name('wisata.create');
    Route::post('/wisata', [WisataController::class, 'store'])->name('wisata.store');
    Route::get('/wisata/{id}/edit', [WisataController::class, 'edit'])->name('wisata.edit');
    Route::put('/wisata/{id}', [WisataController::class, 'update'])->name('wisata.update');
    Route::delete('/wisata/{id}', [WisataController::class, 'destroy'])->name('wisata.destroy');
});

// ---------------------------------------------
// HALAMAN AUTH (LOGIN & REGISTER)
// ---------------------------------------------
Route::get('/login', function () { return view('login'); })->name('login');
Route::post('/login', [AuthController::class, 'loginPost']); 

Route::get('/register', function () { return view('register'); })->name('register');
Route::post('/register', [AuthController::class, 'registerPost']); 

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');