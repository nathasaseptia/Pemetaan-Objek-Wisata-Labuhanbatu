<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
    'nama_wisata', 
    'kategori', 
    'deskripsi', 
    'alamat', 
    'fasilitas', 
    'images' // <-- PASTIKAN INI ADA
];

    // Relasi: Satu wisata punya banyak ulasan
    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }
}