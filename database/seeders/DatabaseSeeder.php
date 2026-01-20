<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Jalur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'User', 'password' => Hash::make('password'), 'role' => 'user']
        );

        Jalur::firstOrCreate(
            ['nama_jalur' => 'Jalur Utama'],
            ['deskripsi' => 'Jalur utama pendakian Gunung Buthak.', 'status' => 'open', 'harga' => 25000]
        );

        Jalur::firstOrCreate(
            ['nama_jalur' => 'Jalur Alternatif'],
            ['deskripsi' => 'Contoh jalur alternatif.', 'status' => 'open', 'harga' => 25000]
        );
    }
}
