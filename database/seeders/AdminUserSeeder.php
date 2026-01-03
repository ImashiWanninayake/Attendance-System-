<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Check if an admin already exists
        if (!User::where('email', 'admin@mizuho.com')->exists()) {
            User::create([
                'name' => 'System Admin',
                'email' => 'admin@mizuho.com',
                'password' => Hash::make('admin123'), 
                'role' => 'admin',
            ]);
        }
    }
}
