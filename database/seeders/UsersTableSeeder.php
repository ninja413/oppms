<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // You should choose a strong password.
            'created_at' => now(),
            'updated_at' => now(),
            // If you have a 'role' column or similar on your users table, set it as well
            'role' => 'admin', // Assuming your role column accepts a string identifier
        ]);
    }
}
