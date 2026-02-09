<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@undangan.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Staf',
                'email' => 'staf@undangan.com',
                'password' => Hash::make('staf123'),
                'role' => 'staf',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Tamu',
                'email' => 'tamu@undangan.com',
                'password' => Hash::make('tamu123'),
                'role' => 'tamu',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
