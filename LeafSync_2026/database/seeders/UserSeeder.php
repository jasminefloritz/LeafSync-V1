<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the Admin User
        User::create([
            'name' => 'LeafSync Admin',
            'email' => 'admin@leaf.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create the Employee/Staff User
        User::create([
            'name' => 'LeafSync Staff',
            'email' => 'staff@leaf.com',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);
    }
}