<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal, hanya dibuat bila belum ada akun sama sekali.
        // Email: admin@contoh.test · Password: password. Segera ganti setelah masuk pertama kali.
        if (! User::exists()) {
            User::create(['email' => 'admin@contoh.test', 'name' => 'Admin', 'password' => 'password']);
        }

        $this->call(DataPmiiSeeder::class);
    }
}
