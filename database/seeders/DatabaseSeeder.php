<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'username' => 'admin',
            'password' => 'admin123',   // otomatis di-hash oleh cast 'hashed'. GANTI setelah login pertama.
            'role'     => 'admin',
        ]);
        $admin->buatDataAwal();
    }
}
