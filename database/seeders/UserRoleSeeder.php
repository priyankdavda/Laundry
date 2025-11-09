<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        // Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@laundry.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 1, // Super Admin
            ]
        );

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role' => 2, // Admin
            ]
        );
    }
}
