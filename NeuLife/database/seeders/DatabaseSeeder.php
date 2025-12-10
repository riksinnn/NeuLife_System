<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            // Other Seeders here (e.g., UserSeeder::class),
            ProductSeeder::class, // Add your new seeder here
        ]);

        $this->call([
        UsersSeeder::class,
    ]);
    }
    
}
