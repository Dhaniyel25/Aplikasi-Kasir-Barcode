<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya membuat akun jika belum ada. Password yang sudah diganti tidak ditimpa.
        User::firstOrCreate(
            ['email' => 'admin@warung.test'],
            ['name' => 'Super Admin', 'password' => Hash::make('admin12345')]
        );
    }
}
