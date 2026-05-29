<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'test',
            'email'    => 'test@example.com',
            'password' => bcrypt('password'),
            'role'     => 'warga',
            'no_hp'    => '081234567890',
        ]);

        User::create([
            'name'     => 'ryan',
            'email'    => 'ryan@example.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'no_hp'    => '081234567891',
        ]);
    }
}
