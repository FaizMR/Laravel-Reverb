<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Buat User Admin
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat User Faiz
        $faiz = User::factory()->create([
            'name' => 'Faiz Muhammad',
            'email' => 'faiz@gmail.com',
            'password' => Hash::make('password'),
        ]);

        // 3. Buat Riwayat Pesan Awal (Opsional, agar chat tidak kosong)
        Message::create([
            'user_id' => $admin->id,
            'receiver_id' => $faiz->id,
            'message' => 'Halo Faiz, selamat datang di sistem chat!',
        ]);

        Message::create([
            'user_id' => $faiz->id,
            'receiver_id' => $admin->id,
            'message' => 'Terima kasih Admin! Reverb sudah berjalan lancar.',
        ]);
    }
}
