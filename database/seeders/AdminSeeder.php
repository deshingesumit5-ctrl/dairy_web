<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::where('email', 'admin@gmail.com')->exists()) {
            User::create([
                'name' => 'Main Dairy Admin',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin@123'),
                'user_type' => 'main_dairy_admin',
                'is_active' => true,
            ]);
        }
    }
}
