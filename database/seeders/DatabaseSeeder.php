<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\WorkingMode;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'sadmin@gmail.com',
            'password' => '123456', // password
        ]);

        WorkingMode::insert([
            ['name' => 'Work from Home'],
            ['name' => 'Hybrid'],
            ['name' => 'In-Office'],
        ]);


        
    }
}
