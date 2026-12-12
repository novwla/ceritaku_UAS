<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Ceritaku',
            'email' => 'admin@ceritaku.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pengunjung Ceritaku',
            'email' => 'user@ceritaku.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}