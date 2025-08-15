<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1234567890',
            'address' => '123 Admin Street',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'username' => 'admin',
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+0987654321',
            'address' => '456 User Avenue',
            'date_of_birth' => '1995-05-15',
            'gender' => 'female',
            'username' => 'user',
        ]);

        // Create test user for API testing
        User::create([
            'name' => 'API Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1112223333',
            'address' => '789 Test Road',
            'date_of_birth' => '1988-12-25',
            'gender' => 'male',
            'username' => 'testuser',
        ]);
    }
}
