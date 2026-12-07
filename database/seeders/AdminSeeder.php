<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun administrator. Password disimpan dalam bentuk HASH (bukan teks asli).
        User::updateOrCreate(
            ['email' => 'admin@tasa.com'],
            [
                'name'     => 'Administrator TASA',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
