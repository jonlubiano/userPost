<?php

namespace Database\Seeders;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\PostSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call UserSeeder to create 20 users
        $this->call([PostSeeder::class]);
        $this->call([UserSeeder::class]);
    }
}
