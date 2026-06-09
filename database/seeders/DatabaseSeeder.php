<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalur VIP: Bikin akun Admin
        User::create([
            'name'     => 'Admin Dian',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin1234'), 
            'role'     => 'admin', 
        ]);

        // Akun dummy user biasa buat ngetes
        User::create([
            'name'     => 'Pengunjung Biasa',
            'email'    => 'user@gmail.com',
            'password' => Hash::make('user1234'),
            'role'     => 'user',
        ]);
    }
}