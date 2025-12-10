<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Create a specific user
        User::create([
            'name' => 'Sample User',
            'email' => 'sample@example.com',
            'password' => Hash::make('sample123'), // Always hash passwords
        ]);

        User::create([
            'name' => 'Matyo Vay Yourt',
            'email' => 'matyo@gmail.com',
            'password' => Hash::make('password'), // Always hash passwords
        ]);

        // Create multiple users with a factory (Laravel 8+)
        //User::factory()->count(10)->create();
    }
}
