<?php

namespace Database\Seeders;



// database/seeders/UserSeeder.php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staf',
            'email' => 'staf@example.com',
            'password' => Hash::make('password'),
            'role' => 'staf',
        ]);

        User::create([
            'name' => 'Tamu',
            'email' => 'tamu@example.com',
            'password' => Hash::make('password'),
            'role' => 'tamu',
        ]);
    }
}

