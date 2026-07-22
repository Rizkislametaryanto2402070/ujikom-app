<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun admin -- role WAJIB ditulis eksplisit 'admin'
        // (kalau tidak ditulis, akan jatuh ke default 'customer' sesuai migration tadi)
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'), // bcrypt() -> mengenkripsi password, JANGAN simpan teks polos
            'role' => 'admin',
        ]);
    }
}