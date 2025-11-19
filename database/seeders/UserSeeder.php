<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Rental',
            'email' => 'admin@rental.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Customer Example',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'phone' => '081298765432',
        ]);
    }
}