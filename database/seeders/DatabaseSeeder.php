<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sushiyay.com'],
            [
                'name'     => 'Admin Sushi Yay',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'user@sushiyay.com'],
            [
                'name'     => 'Pelanggan Sushi',
                'password' => Hash::make('user123'),
                'role'     => 'user',
            ]
        );
    }
}
